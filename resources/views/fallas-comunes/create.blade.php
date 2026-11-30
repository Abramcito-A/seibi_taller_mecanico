@extends('layouts.app')

@section('title', 'Nueva falla común')

@section('content')
    <x-ui.page-header title="Nueva falla común" description="Aparecerá como opción rápida en la recepción.">
        <x-slot:actions><x-ui.back-button :fallback="route('fallas-comunes.index')" /></x-slot:actions>
    </x-ui.page-header>
    <x-ui.card class="mx-auto max-w-2xl">
        <form method="POST" action="{{ route('fallas-comunes.store') }}" class="space-y-5">
            @csrf
            <x-ui.input name="nombre" label="Falla" required maxlength="120" placeholder="Ej. Ruido al frenar" hint="Escríbela como la reportaría el cliente; este texto se agrega a «Falla o servicio reportado»." />
            <div class="flex justify-end gap-3 border-t border-seibi-border pt-5">
                <x-ui.button :href="route('fallas-comunes.index')" variant="neutral">Cancelar</x-ui.button>
                <x-ui.button type="submit">Guardar</x-ui.button>
            </div>
        </form>
    </x-ui.card>
@endsection
