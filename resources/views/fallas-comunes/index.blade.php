@extends('layouts.app')

@section('title', 'Fallas comunes')

@section('content')
    <x-ui.page-header title="Fallas comunes" description="Catálogo que la recepción selecciona con un clic al registrar la falla reportada.">
        <x-slot:actions>
            <x-ui.button :href="route('fallas-comunes.create')" icon="plus">Nueva falla</x-ui.button>
        </x-slot:actions>
    </x-ui.page-header>

    <x-ui.panel title="Catálogo" :description="$fallas->total().' falla(s) registradas'" padding="p-0">
        <form method="GET" action="{{ route('fallas-comunes.index') }}" class="flex gap-3 border-b border-seibi-border p-4">
            <x-ui.input name="q" label="Buscar falla" :value="$search" placeholder="Ej. frenos" />
            <div class="flex items-end"><x-ui.button type="submit" variant="secondary">Buscar</x-ui.button></div>
        </form>
        @if ($fallas->isEmpty())
            <x-ui.empty-state title="Sin fallas registradas" description="Agrega las fallas que más se reportan en el taller." icon="wrench" />
        @else
            <ul class="divide-y divide-seibi-border">
                @foreach ($fallas as $falla)
                    <li class="flex flex-wrap items-center justify-between gap-3 px-4 py-3">
                        <div class="flex min-w-0 items-center gap-3">
                            <span class="text-sm font-semibold {{ $falla->activa ? 'text-seibi-ink' : 'text-slate-400 line-through' }}">{{ $falla->nombre }}</span>
                            <x-ui.badge :tone="$falla->activa ? 'success' : 'neutral'">{{ $falla->activa ? 'Visible en recepción' : 'Oculta' }}</x-ui.badge>
                        </div>
                        <div class="flex items-center gap-3">
                            <a href="{{ route('fallas-comunes.edit', $falla) }}" class="text-sm font-semibold text-seibi-navy hover:underline">Editar</a>
                            <form method="POST" action="{{ route('fallas-comunes.toggle-active', $falla) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="text-sm font-semibold {{ $falla->activa ? 'text-status-error' : 'text-status-success' }}">{{ $falla->activa ? 'Ocultar' : 'Mostrar' }}</button>
                            </form>
                        </div>
                    </li>
                @endforeach
            </ul>
        @endif
        @if ($fallas->hasPages())
            <div class="border-t border-seibi-border p-4">{{ $fallas->links() }}</div>
        @endif
    </x-ui.panel>
@endsection
