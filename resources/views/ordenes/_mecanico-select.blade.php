{{-- Mecánico al que se asigna el vehículo; solo él podrá ver y trabajar la orden. --}}
<x-ui.select name="id_mecanico" label="Mecánico asignado" required>
    <option value="">Selecciona un mecánico</option>
    @foreach ($mecanicos as $mecanico)
        <option value="{{ $mecanico->id }}" @selected((string) $selectedMechanic === (string) $mecanico->id)>{{ $mecanico->name }}</option>
    @endforeach
</x-ui.select>
@if ($mecanicos->isEmpty())
    <p class="mt-1.5 text-xs text-status-error">No hay mecánicos activos. Pide al administrador que registre o active uno.</p>
@else
    <p class="mt-1.5 text-xs text-slate-500">Solo este mecánico verá la orden.</p>
@endif
