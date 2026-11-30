@extends('layouts.app')

@section('title', 'Editar falla común')

@section('content')
    <x-ui.page-header title="Editar falla común" description="Los cambios solo afectan a las recepciones nuevas.">
        <x-slot:actions><x-ui.back-button :fallback="route('fallas-comunes.index')" /></x-slot:actions>
    </x-ui.page-header>
    <x-ui.card class="mx-auto max-w-2xl">
        <form method="POST" action="{{ route('fallas-comunes.update', $falla) }}" class="space-y-5">
            @csrf
            @method('PATCH')
            <x-ui.input name="nombre" label="Falla" :value="$falla->nombre" required maxlength="120" />
            <label class="flex items-center gap-2 text-sm text-seibi-ink">
                <input name="activa" type="hidden" value="0">
                <input name="activa" type="checkbox" value="1" {{ old('activa', $falla->activa) ? 'checked' : '' }} class="rounded border-seibi-border">
                Mostrar en la recepción
            </label>
            <div class="flex justify-end gap-3 border-t border-seibi-border pt-5">
                <x-ui.button :href="route('fallas-comunes.index')" variant="neutral">Cancelar</x-ui.button>
                <x-ui.button type="submit">Guardar cambios</x-ui.button>
            </div>
        </form>
    </x-ui.card>
@endsection
