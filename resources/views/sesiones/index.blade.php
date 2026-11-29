@extends('layouts.app')

@section('title', 'Mis sesiones')

@section('content')
    <x-ui.page-header title="Mis sesiones" description="Dispositivos donde tu cuenta está abierta ahora. Si no reconoces alguno, ciérralo y avisa al administrador para cambiar tu contraseña." />

    <x-ui.card class="mx-auto max-w-3xl" padding="p-0">
        <ul class="divide-y divide-seibi-border">
            @foreach ($sessions as $session)
                <li class="flex flex-wrap items-center gap-4 px-5 py-4">
                    <span class="grid size-10 shrink-0 place-items-center rounded-lg bg-seibi-workspace text-seibi-navy">
                        <i data-lucide="{{ $session['is_mobile'] ? 'smartphone' : 'laptop' }}" class="size-5" aria-hidden="true"></i>
                    </span>
                    <div class="min-w-0 flex-1">
                        <p class="flex flex-wrap items-center gap-2 text-sm font-semibold text-seibi-ink">
                            {{ $session['device'] }}
                            @if ($session['is_current'])<x-ui.badge tone="success">Este dispositivo</x-ui.badge>@endif
                        </p>
                        <p class="mt-0.5 text-xs text-slate-500">
                            IP {{ $session['ip_address'] ?? 'desconocida' }} ·
                            {{ $session['is_current'] ? 'Activa ahora' : 'Última actividad '.\App\Models\Cotizacion::formatForDisplay($session['last_activity'], 'd/m/Y H:i') }}
                        </p>
                    </div>
                    @unless ($session['is_current'])
                        <form method="POST" action="{{ route('sesiones.destroy', $session['reference']) }}">
                            @csrf
                            @method('DELETE')
                            <x-ui.button type="submit" variant="neutral" icon="log-out">Cerrar</x-ui.button>
                        </form>
                    @endunless
                </li>
            @endforeach
        </ul>

        @if ($sessions->count() > 1)
            <form method="POST" action="{{ route('sesiones.destroy-others') }}" class="flex flex-wrap items-center justify-between gap-3 border-t border-seibi-border bg-seibi-workspace px-5 py-4">
                @csrf
                @method('DELETE')
                <p class="text-sm text-slate-600">Tienes la cuenta abierta en {{ $sessions->count() }} dispositivos.</p>
                <x-ui.button type="submit" variant="secondary">Cerrar las demás sesiones</x-ui.button>
            </form>
        @endif
    </x-ui.card>
@endsection
