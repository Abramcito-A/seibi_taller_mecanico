<?php

namespace App\Http\Controllers;

use App\Http\Requests\VehiculoRequest;
use App\Models\Cliente;
use App\Models\Vehiculo;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class VehiculoController extends Controller
{
    public function index(Request $request)
    {
        $query = Vehiculo::with('cliente');

        if ($q = $request->input('q')) {
            $query->where(function ($builder) use ($q) {
                $builder->where('marca', 'like', "%{$q}%")
                    ->orWhere('modelo', 'like', "%{$q}%")
                    ->orWhere('placas', 'like', "%{$q}%");
            });
        }

        if ($clienteUlid = $request->query('cliente')) {
            $query->whereHas('cliente', fn ($cliente) => $cliente->where('ulid', (string) $clienteUlid));
        }

        $vehiculos = $query->orderBy('fecha_registro', 'desc')->paginate(15)->withQueryString();
        $clientes = Cliente::orderBy('apellido')->orderBy('nombre')->get(['id_cliente', 'ulid', 'nombre', 'apellido']);

        return view('vehiculos.index', compact('vehiculos', 'clientes'));
    }

    /** Pantallas desde las que se puede abrir «Nuevo vehículo» y a las que se regresa al guardarlo. */
    private const ORIGINS = ['cliente', 'recepcion'];

    public function create(Request $request)
    {
        // Desde el perfil del cliente o desde una recepción el cliente ya está decidido: se muestra fijo.
        $lockedClient = $request->filled('cliente')
            ? Cliente::query()->where('ulid', (string) $request->query('cliente'))->first(['id_cliente', 'ulid', 'nombre', 'apellido', 'telefono'])
            : null;
        $clientes = $lockedClient === null
            ? Cliente::orderBy('apellido')->orderBy('nombre')->get(['id_cliente', 'nombre', 'apellido'])
            : collect();
        $origen = in_array($request->query('origen'), self::ORIGINS, true) ? $request->query('origen') : null;

        return view('vehiculos.create', [
            'clientes' => $clientes,
            'lockedClient' => $lockedClient,
            'origen' => $origen,
            'years' => self::yearOptions(),
        ]);
    }

    public function store(VehiculoRequest $request)
    {
        $vehiculo = Vehiculo::create($this->normalizeIdentifiers($request->validated()));

        return match ($request->input('origen')) {
            'recepcion' => redirect()->route('ordenes.create', ['cliente' => $vehiculo->cliente->ulid])
                ->with('success', 'Vehículo registrado. Ya puedes seleccionarlo para la recepción.'),
            'cliente' => redirect()->route('clientes.show', $vehiculo->cliente)
                ->with('success', 'Vehículo registrado exitosamente.'),
            default => redirect()->route('vehiculos.show', $vehiculo)
                ->with('success', 'Vehículo registrado exitosamente.'),
        };
    }

    public function show(Vehiculo $vehiculo)
    {
        $vehiculo->load('cliente');

        return view('vehiculos.show', compact('vehiculo'));
    }

    public function edit(Vehiculo $vehiculo)
    {
        $clientes = Cliente::orderBy('apellido')->orderBy('nombre')->get(['id_cliente', 'nombre', 'apellido']);

        return view('vehiculos.edit', [
            'vehiculo' => $vehiculo,
            'clientes' => $clientes,
            'years' => self::yearOptions((int) $vehiculo->anio),
        ]);
    }

    /**
     * Años seleccionables, del más reciente (año próximo, por modelos adelantados) al más antiguo.
     * Si el vehículo ya tiene un año fuera del rango se agrega para no perderlo al editar.
     *
     * @return list<int>
     */
    private static function yearOptions(?int $current = null): array
    {
        $years = range((int) date('Y') + 1, 1950);
        if ($current !== null && $current > 0 && ! in_array($current, $years, true)) {
            $years[] = $current;
        }

        return $years;
    }

    public function update(VehiculoRequest $request, Vehiculo $vehiculo)
    {
        $vehiculo->update($this->normalizeIdentifiers($request->validated()));

        return redirect()->route('vehiculos.show', $vehiculo)
            ->with('success', 'Vehículo actualizado exitosamente.');
    }

    /**
     * Placas y número de serie se guardan en mayúsculas y sin espacios sobrantes para buscarlos y compararlos igual.
     *
     * @param  array<string, mixed>  $validated
     * @return array<string, mixed>
     */
    private function normalizeIdentifiers(array $validated): array
    {
        foreach (['placas', 'numero_serie'] as $field) {
            if (array_key_exists($field, $validated)) {
                $value = Str::upper(trim((string) $validated[$field]));
                $validated[$field] = $value === '' ? null : $value;
            }
        }

        return $validated;
    }
}
