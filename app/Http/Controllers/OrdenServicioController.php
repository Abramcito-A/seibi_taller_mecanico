<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\Evidencia;
use App\Models\FallaComun;
use App\Models\HistorialEstado;
use App\Models\OrdenServicio;
use App\Models\User;
use App\Services\Reparaciones\RepairWorkService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Throwable;

class OrdenServicioController extends Controller
{
    private const MAX_PHOTOS = 10;

    private const STATUS_LABELS = OrdenServicio::STATUS_LABELS;

    public function __construct(private RepairWorkService $repairWorks) {}

    public function index(Request $request): View
    {
        $query = OrdenServicio::query()->visibleTo($request->user())->with(['vehiculo.cliente', 'mecanico']);
        $search = trim((string) $request->query('q', ''));
        $status = $request->query('estado');

        if ($search !== '') {
            $query->where(function (Builder $orders) use ($search): void {
                $pattern = '%'.$search.'%';

                $orders->where('folio', 'like', $pattern)
                    ->orWhereHas('vehiculo', function (Builder $vehicles) use ($pattern): void {
                        $vehicles->where(function (Builder $vehicleFields) use ($pattern): void {
                            $vehicleFields->where('marca', 'like', $pattern)
                                ->orWhere('modelo', 'like', $pattern)
                                ->orWhere('placas', 'like', $pattern);
                        })->orWhereHas('cliente', function (Builder $clients) use ($pattern): void {
                            $clients->where('nombre', 'like', $pattern)
                                ->orWhere('apellido', 'like', $pattern)
                                ->orWhere('telefono', 'like', $pattern)
                                ->orWhere('correo', 'like', $pattern);
                        });
                    });
            });
        }

        if (is_string($status) && array_key_exists($status, self::STATUS_LABELS)) {
            if ($status === 'esperando_refacciones') {
                $query->whereIn('estado', ['esperando_refacciones', 'esperando_refaccion']);
            } else {
                $query->where('estado', $status);
            }
        }

        return view('ordenes.index', [
            'ordenes' => $query->latest('fecha_ingreso')->paginate(15)->withQueryString(),
            'statusLabels' => self::STATUS_LABELS,
            'statusTones' => [
                'recibida' => 'pending',
                'en_diagnostico' => 'info',
                'esperando_aprobacion' => 'pending',
                'esperando_refaccion' => 'pending',
                'esperando_refacciones' => 'pending',
                'en_reparacion' => 'info',
                'lista_entrega' => 'success',
                'entregada' => 'success',
                'cerrada' => 'neutral',
                'cancelada' => 'error',
            ],
            'filters' => ['q' => $search, 'estado' => $status],
        ]);
    }

    public function create(Request $request): View
    {
        $selectedClient = $request->filled('cliente')
            ? Cliente::query()->with('vehiculos')->firstWhere('ulid', (string) $request->query('cliente'))
            : null;

        return view('ordenes.create', [
            'selectedClient' => $selectedClient,
            'statusLabels' => self::STATUS_LABELS,
            'mecanicos' => User::query()->activeMechanics()->get(['id', 'name']),
            'fallasComunes' => FallaComun::query()->activas()->get(['id_falla', 'nombre']),
            'maxPhotos' => self::MAX_PHOTOS,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateReception($request);
        $photos = $validated['fotografias'] ?? [];
        $photoDescriptions = $validated['descripciones_fotografias'] ?? [];
        $storedPaths = [];

        try {
            $orden = DB::transaction(function () use ($request, $validated, $photos, $photoDescriptions, &$storedPaths): OrdenServicio {
                $orden = new OrdenServicio;
                $orden->id_vehiculo = $validated['id_vehiculo'];
                $orden->id_usuario = $request->user()->getKey();
                $orden->id_mecanico = $validated['id_mecanico'];
                $orden->id_orden_origen = null;
                $orden->folio = $this->generateFolio();
                $orden->tipo_orden = 'normal';
                $orden->fecha_ingreso = $this->receptionDateFromInput($validated['fecha_ingreso']);
                $orden->kilometraje_ingreso = null;
                $orden->descripcion_problema = $validated['descripcion_problema'];
                $orden->observaciones = null;
                $orden->estado = 'recibida';
                $orden->fecha_cierre = null;
                $orden->save();

                HistorialEstado::query()->create([
                    'id_orden' => $orden->id_orden,
                    'id_usuario' => $request->user()->getKey(),
                    'estado_anterior' => null,
                    'estado_nuevo' => 'recibida',
                    'comentario' => 'Recepción inicial del vehículo. Asignado a '.User::query()->whereKey($validated['id_mecanico'])->value('name').'.',
                ]);

                $this->storeReceptionPhotos($orden, $photos, $photoDescriptions, $request->user(), $storedPaths);

                return $orden;
            });
        } catch (Throwable $exception) {
            $this->removeStoredFiles($storedPaths);

            throw $exception;
        }

        return redirect()->route('ordenes.show', $orden)
            ->with('success', "Recepción guardada. Folio {$orden->folio}.");
    }

    public function show(Request $request, OrdenServicio $orden): View
    {
        $orden->load([
            'vehiculo.cliente',
            'usuarioResponsable',
            'mecanico',
            'historialEstados.usuario',
            'evidencias.usuario',
            'cotizaciones.detalles',
        ]);

        $validSections = ['resumen', 'recepcion', 'diagnosticos', 'cotizaciones', 'seguimiento', 'evidencias', 'historial'];
        $section = $request->string('seccion')->toString();
        if (! in_array($section, $validSections, true)) {
            $section = 'resumen';
        }

        $tracking = $section === 'seguimiento' ? $this->repairWorks->internalTracking($orden) : null;

        $diagnosisQuery = $orden->diagnosticos()
            ->with(['usuario', 'evidencias'])
            ->orderByDesc('fecha_diagnostico')
            ->orderByDesc('id_diagnostico');

        $diagnosisSearch = trim($request->string('diagnostico_q')->toString());
        $diagnosisSeverity = $request->string('severidad')->toString();
        if ($diagnosisSearch !== '') {
            $diagnosisQuery->where('titulo', 'like', '%'.$diagnosisSearch.'%');
        }
        if (in_array($diagnosisSeverity, ['baja', 'media', 'alta', 'critica'], true)) {
            $diagnosisQuery->where('severidad', $diagnosisSeverity);
        }

        $diagnosticos = $diagnosisQuery->paginate(5)->withQueryString();

        return view('ordenes.show', [
            'orden' => $orden,
            'statusLabels' => self::STATUS_LABELS,
            'section' => $section,
            'diagnosticos' => $diagnosticos,
            'diagnosisFilters' => [
                'q' => $diagnosisSearch,
                'severidad' => $diagnosisSeverity,
            ],
            'highlightedDiagnosisId' => $request->integer('destacado') ?: null,
            'tracking' => $tracking,
        ]);
    }

    public function edit(Request $request, OrdenServicio $orden): View
    {
        abort_unless($orden->estado === 'recibida', 403);

        $search = trim((string) $request->query('q', ''));
        $clientQuery = Cliente::query()->buscar($search);

        $selectedClient = $request->filled('cliente')
            ? Cliente::query()->with('vehiculos')->firstWhere('ulid', (string) $request->query('cliente'))
            : Cliente::query()->with('vehiculos')->find($orden->vehiculo->id_cliente);
        $clients = $clientQuery->orderBy('apellido')->orderBy('nombre')->limit(50)->get();

        if ($selectedClient !== null && ! $clients->contains('id_cliente', $selectedClient->id_cliente)) {
            $clients->prepend($selectedClient);
        }

        return view('ordenes.edit', [
            'orden' => $orden->load('vehiculo'),
            'clientes' => $clients,
            'selectedClient' => $selectedClient,
            'search' => $search,
            'receptionPhotos' => $this->receptionPhotos($orden),
            'maxPhotos' => self::MAX_PHOTOS,
            'mecanicos' => $this->assignableMechanics($orden),
            'fallasComunes' => FallaComun::query()->activas()->get(['id_falla', 'nombre']),
        ]);
    }

    public function update(Request $request, OrdenServicio $orden): RedirectResponse
    {
        abort_unless($orden->estado === 'recibida', 403);

        $validated = $this->validateReception($request, $orden);
        $photos = $validated['fotografias'] ?? [];
        $photoDescriptions = $validated['descripciones_fotografias'] ?? [];
        $savedDescriptions = $validated['descripciones_guardadas'] ?? [];
        $storedPaths = [];
        $removedPaths = [];

        // Fotografías de recepción ya guardadas que el usuario marcó para quitar (solo de esta orden).
        $existingPhotos = $this->receptionPhotos($orden);
        $removeIds = collect($request->input('quitar_fotografias', []))
            ->map(fn ($id): int => (int) $id)
            ->filter(fn (int $id): bool => $existingPhotos->contains('id_evidencia', $id))
            ->values()
            ->all();

        if ($existingPhotos->count() - count($removeIds) + count($photos) > self::MAX_PHOTOS) {
            throw ValidationException::withMessages([
                'fotografias' => 'La recepción puede tener hasta '.self::MAX_PHOTOS.' fotografías en total. Ya tiene '
                    .($existingPhotos->count() - count($removeIds)).'; quita alguna o agrega menos.',
            ]);
        }

        try {
            DB::transaction(function () use ($request, $orden, $validated, $photos, $photoDescriptions, $savedDescriptions, $removeIds, &$storedPaths, &$removedPaths): void {
                $lockedOrder = OrdenServicio::query()->lockForUpdate()->findOrFail($orden->id_orden);
                abort_unless($lockedOrder->estado === 'recibida', 403);

                if ($removeIds !== []) {
                    $toRemove = Evidencia::query()
                        ->where('id_orden', $lockedOrder->id_orden)
                        ->where('etapa', Evidencia::ETAPA_RECEPCION)
                        ->whereIn('id_evidencia', $removeIds)
                        ->get();
                    $removedPaths = $toRemove->pluck('ruta_archivo')->filter()->all();
                    Evidencia::query()->whereIn('id_evidencia', $toRemove->modelKeys())->delete();
                }

                // Descripción de las fotografías que se conservan (solo de la recepción de esta orden).
                foreach ($savedDescriptions as $evidenceId => $description) {
                    if (in_array((int) $evidenceId, $removeIds, true)) {
                        continue;
                    }
                    Evidencia::query()
                        ->where('id_orden', $lockedOrder->id_orden)
                        ->where('etapa', Evidencia::ETAPA_RECEPCION)
                        ->whereKey((int) $evidenceId)
                        ->update(['descripcion' => trim((string) $description) ?: null]);
                }

                $previousMechanic = $lockedOrder->id_mecanico;
                $lockedOrder->id_vehiculo = $validated['id_vehiculo'];
                $lockedOrder->id_mecanico = $validated['id_mecanico'];
                $lockedOrder->fecha_ingreso = $this->receptionDateFromInput($validated['fecha_ingreso']);
                $lockedOrder->descripcion_problema = $validated['descripcion_problema'];
                $lockedOrder->save();

                if ((int) $previousMechanic !== (int) $validated['id_mecanico']) {
                    HistorialEstado::query()->create([
                        'id_orden' => $lockedOrder->id_orden,
                        'id_usuario' => $request->user()->getKey(),
                        'estado_anterior' => $lockedOrder->estado,
                        'estado_nuevo' => $lockedOrder->estado,
                        'comentario' => 'Vehículo asignado a '.User::query()->whereKey($validated['id_mecanico'])->value('name').'.',
                    ]);
                }

                $this->storeReceptionPhotos($lockedOrder, $photos, $photoDescriptions, $request->user(), $storedPaths);
            });
        } catch (Throwable $exception) {
            $this->removeStoredFiles($storedPaths);

            throw $exception;
        }

        // Los archivos de las fotografías quitadas se borran solo después de confirmar la transacción.
        $this->removeStoredFiles($removedPaths);

        return redirect()->route('ordenes.show', $orden)
            ->with('success', 'Datos de recepción actualizados.');
    }

    public function iniciarDiagnostico(Request $request, OrdenServicio $orden): RedirectResponse
    {
        DB::transaction(function () use ($request, $orden): void {
            $lockedOrder = OrdenServicio::query()->lockForUpdate()->findOrFail($orden->id_orden);
            abort_unless($lockedOrder->estado === 'recibida', 403);

            $lockedOrder->estado = 'en_diagnostico';
            $lockedOrder->save();

            HistorialEstado::query()->create([
                'id_orden' => $lockedOrder->id_orden,
                'id_usuario' => $request->user()->getKey(),
                'estado_anterior' => 'recibida',
                'estado_nuevo' => 'en_diagnostico',
                'comentario' => 'El diagnóstico fue iniciado por el personal técnico.',
            ]);
        });

        return redirect()->route('ordenes.show', $orden)
            ->with('success', 'La orden pasó a diagnóstico.');
    }

    private function validateReception(Request $request, ?OrdenServicio $orden = null): array
    {
        $clientId = $request->input('id_cliente');
        $currentMechanicId = $orden?->id_mecanico;

        $validated = $request->validate([
            'id_cliente' => ['required', 'integer', Rule::exists('clientes', 'id_cliente')],
            'id_vehiculo' => [
                'required',
                'integer',
                Rule::exists('vehiculos', 'id_vehiculo')->where('id_cliente', $clientId),
            ],
            'id_mecanico' => [
                'required',
                'integer',
                // Mecánico activo; al corregir se acepta el ya asignado aunque después se haya desactivado.
                function (string $attribute, mixed $value, \Closure $fail) use ($currentMechanicId): void {
                    $isActiveMechanic = User::query()->activeMechanics()->whereKey((int) $value)->exists();
                    if (! $isActiveMechanic && (int) $value !== (int) $currentMechanicId) {
                        $fail('Selecciona un mecánico activo.');
                    }
                },
            ],
            'fecha_ingreso' => ['required', 'date'],
            'quitar_fotografias' => ['nullable', 'array'],
            'quitar_fotografias.*' => ['integer'],
            'descripcion_problema' => ['required', 'string', 'max:5000'],
            'fotografias' => ['nullable', 'array', 'max:'.self::MAX_PHOTOS],
            'fotografias.*' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'descripciones_fotografias' => ['nullable', 'array'],
            'descripciones_fotografias.*' => ['nullable', 'string', 'max:255'],
            'descripciones_guardadas' => ['nullable', 'array'],
            'descripciones_guardadas.*' => ['nullable', 'string', 'max:255'],
        ], [
            'id_mecanico.required' => 'Asigna el vehículo a un mecánico.',
            'descripciones_fotografias.*.max' => 'La descripción de cada fotografía puede tener hasta 255 caracteres.',
            'descripciones_guardadas.*.max' => 'La descripción de cada fotografía puede tener hasta 255 caracteres.',
            'id_cliente.required' => 'Selecciona un cliente.',
            'id_cliente.exists' => 'El cliente seleccionado no existe.',
            'id_vehiculo.required' => 'Selecciona un vehículo.',
            'id_vehiculo.exists' => 'El vehículo no pertenece al cliente seleccionado.',
            'fecha_ingreso.required' => 'Indica la fecha y hora de ingreso.',
            'descripcion_problema.required' => 'Describe la falla o servicio reportado.',
            'fotografias.array' => 'Las fotografías no tienen un formato válido.',
            'fotografias.max' => 'Puedes adjuntar hasta '.self::MAX_PHOTOS.' fotografías.',
            'fotografias.*.image' => 'Cada archivo debe ser una imagen válida.',
            'fotografias.*.mimes' => 'Solo se admiten imágenes JPEG, PNG o WebP.',
            'fotografias.*.max' => 'Cada fotografía debe pesar como máximo 5 MB.',
        ]);

        // Cada fotografía nueva necesita su descripción (qué muestra: rasguño, golpe, testigo encendido, etc.).
        $descriptionErrors = [];
        foreach (array_keys($validated['fotografias'] ?? []) as $index) {
            if (trim((string) ($validated['descripciones_fotografias'][$index] ?? '')) === '') {
                $descriptionErrors["descripciones_fotografias.$index"] = 'Describe qué muestra la fotografía '.((int) $index + 1).'.';
            }
        }
        if ($descriptionErrors !== []) {
            throw ValidationException::withMessages($descriptionErrors);
        }

        return $validated;
    }

    /**
     * Mecánicos activos; al corregir una recepción se incluye el asignado aunque ya no esté activo.
     *
     * @return \Illuminate\Support\Collection<int, User>
     */
    private function assignableMechanics(OrdenServicio $orden): \Illuminate\Support\Collection
    {
        $mechanics = User::query()->activeMechanics()->get(['id', 'name']);
        if ($orden->id_mecanico !== null && ! $mechanics->contains('id', $orden->id_mecanico)) {
            $current = User::query()->find($orden->id_mecanico, ['id', 'name']);
            if ($current !== null) {
                $mechanics->push($current);
            }
        }

        return $mechanics;
    }

    /**
     * Fotografías de recepción de la orden, en el orden en que se subieron.
     *
     * @return Collection<int, Evidencia>
     */
    private function receptionPhotos(OrdenServicio $orden): Collection
    {
        return Evidencia::query()
            ->where('id_orden', $orden->id_orden)
            ->where('etapa', Evidencia::ETAPA_RECEPCION)
            ->orderBy('id_evidencia')
            ->get();
    }

    /**
     * El recepcionista captura la hora local del taller; se guarda en la zona de la aplicación (UTC).
     */
    private function receptionDateFromInput(string $value): Carbon
    {
        return Carbon::parse($value, config('seibi.display_timezone'))->setTimezone(config('app.timezone'));
    }

    private function generateFolio(): string
    {
        do {
            $folio = 'OS-'.now()->format('Ymd').'-'.Str::upper(Str::random(10));
        } while (OrdenServicio::query()->where('folio', $folio)->exists());

        return $folio;
    }

    /**
     * @param  array<int, UploadedFile>  $photos
     * @param  array<int|string, string|null>  $descriptions  Descripción de cada fotografía, con el mismo índice.
     * @param  array<int, string>  $storedPaths
     */
    private function storeReceptionPhotos(OrdenServicio $orden, array $photos, array $descriptions, User $user, array &$storedPaths): void
    {
        $disk = Storage::disk('private');
        $directory = 'ordenes/'.$orden->id_orden.'/recepcion';

        foreach ($photos as $index => $photo) {
            $mimeType = $photo->getMimeType();
            $extension = match ($mimeType) {
                'image/jpeg' => 'jpg',
                'image/png' => 'png',
                'image/webp' => 'webp',
                default => throw ValidationException::withMessages([
                    'fotografias' => 'Solo se admiten imágenes JPEG, PNG o WebP.',
                ]),
            };
            $internalName = Str::uuid().'.'.$extension;
            $expectedPath = $directory.'/'.$internalName;
            $storedPaths[] = $expectedPath;
            $path = $disk->putFileAs($directory, $photo, $internalName);

            if (! is_string($path) || $path !== $expectedPath) {
                throw new \RuntimeException('No se pudo guardar una fotografía de recepción.');
            }

            $evidence = new Evidencia;
            $evidence->id_orden = $orden->id_orden;
            $evidence->id_diagnostico = null;
            $evidence->id_usuario = $user->getKey();
            $evidence->tipo_archivo = 'imagen';
            $evidence->etapa = Evidencia::ETAPA_RECEPCION;
            $evidence->nombre_archivo = $this->safeOriginalFilename($photo);
            $evidence->ruta_archivo = $path;
            $evidence->tipo_mime = $mimeType;
            $evidence->descripcion = mb_substr(trim((string) ($descriptions[$index] ?? '')), 0, 255) ?: null;
            $evidence->visible_cliente = false;
            $evidence->save();
        }
    }

    private function safeOriginalFilename(UploadedFile $photo): string
    {
        $name = basename(str_replace('\\', '/', $photo->getClientOriginalName()));
        $name = preg_replace('/[\x00-\x1F\x7F]/', '', $name) ?? '';
        $name = trim(mb_substr($name, 0, 255));

        return $name !== '' ? $name : 'fotografia';
    }

    /** @param  array<int, string>  $storedPaths */
    private function removeStoredFiles(array $storedPaths): void
    {
        if ($storedPaths !== []) {
            Storage::disk('private')->delete($storedPaths);
        }
    }
}
