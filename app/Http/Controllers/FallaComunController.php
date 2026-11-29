<?php

namespace App\Http\Controllers;

use App\Models\FallaComun;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Catálogo de fallas comunes que administra el administrador. Las fallas no se eliminan: se desactivan para que
 * dejen de ofrecerse en la recepción.
 */
class FallaComunController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        $fallas = FallaComun::query()
            ->when($search !== '', fn ($query) => $query->where('nombre', 'like', '%'.$search.'%'))
            ->orderByDesc('activa')
            ->orderBy('nombre')
            ->paginate(20)
            ->withQueryString();

        return view('fallas-comunes.index', ['fallas' => $fallas, 'search' => $search]);
    }

    public function create(): View
    {
        return view('fallas-comunes.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateFailure($request);

        FallaComun::query()->create(['nombre' => $validated['nombre'], 'activa' => true]);

        return redirect()->route('fallas-comunes.index')->with('success', 'Falla común agregada.');
    }

    public function edit(FallaComun $falla): View
    {
        return view('fallas-comunes.edit', ['falla' => $falla]);
    }

    public function update(Request $request, FallaComun $falla): RedirectResponse
    {
        $validated = $this->validateFailure($request, $falla);

        $falla->update([
            'nombre' => $validated['nombre'],
            'activa' => $request->boolean('activa'),
        ]);

        return redirect()->route('fallas-comunes.index')->with('success', 'Falla común actualizada.');
    }

    public function toggleActive(FallaComun $falla): RedirectResponse
    {
        $falla->update(['activa' => ! $falla->activa]);

        return back()->with('success', $falla->activa ? 'La falla vuelve a mostrarse en la recepción.' : 'La falla ya no se mostrará en la recepción.');
    }

    /**
     * @return array{nombre: string}
     */
    private function validateFailure(Request $request, ?FallaComun $falla = null): array
    {
        $request->merge(['nombre' => preg_replace('/\s+/', ' ', trim((string) $request->input('nombre')))]);

        return $request->validate([
            'nombre' => [
                'required', 'string', 'max:120',
                Rule::unique('fallas_comunes', 'nombre')->ignore($falla?->id_falla, 'id_falla'),
            ],
        ], [
            'nombre.required' => 'Escribe el nombre de la falla.',
            'nombre.max' => 'El nombre no puede exceder 120 caracteres.',
            'nombre.unique' => 'Esa falla ya existe en el catálogo.',
        ]);
    }
}
