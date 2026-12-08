@extends('layouts.app')

@section('title', 'Editar usuario')

@section('content')
    <x-ui.page-header title="Editar usuario" description="Actualiza datos administrativos, rol y estado." />
    <x-ui.card class="mx-auto max-w-2xl">
        <form method="POST" action="{{ route('usuarios.update', $usuario) }}" class="space-y-5">
            @csrf
            @method('PATCH')
            <x-ui.input name="name" label="Nombre" :value="old('name', $usuario->name)" required maxlength="255" />
            <x-ui.input name="email" label="Correo electrónico" type="email" :value="old('email', $usuario->email)" required maxlength="255" />
            <x-ui.input name="telefono" label="Celular" type="tel" inputmode="tel" autocomplete="off" :value="old('telefono', $usuario->telefono)" required maxlength="20" hint="Se usa para enviarle por SMS el código de recuperación." />
            <x-ui.input name="password" label="Nueva contraseña (opcional)" type="password" minlength="12" maxlength="255" hint="Mínimo 12 caracteres con mayúsculas, minúsculas, números y símbolos." />
            <fieldset class="space-y-2 rounded-lg border border-seibi-border p-4">
                <legend class="px-1 text-sm font-semibold text-seibi-ink">Pregunta secreta</legend>
                <p class="text-sm text-slate-600">
                    @if ($usuario->hasSecurityQuestion())
                        Configurada por el usuario. La respuesta no es visible para nadie.
                    @else
                        Pendiente: el usuario la elegirá en su próximo acceso.
                    @endif
                </p>
                @if ($usuario->hasSecurityQuestion())
                    <label class="flex items-start gap-2 text-sm text-seibi-ink">
                        <input name="reiniciar_pregunta" type="checkbox" value="1" @checked(old('reiniciar_pregunta')) class="mt-0.5 rounded border-seibi-border">
                        <span>Pedirle una pregunta nueva en su próximo acceso <span class="block text-xs text-slate-500">Úsalo si el usuario olvidó su respuesta o cree que alguien la conoce.</span></span>
                    </label>
                @endif
            </fieldset>
            <x-ui.select name="id_rol" label="Rol" required>
                @foreach ($roles as $role)
                    <option value="{{ $role->id_rol }}" {{ (string) old('id_rol', $usuario->id_rol) === (string) $role->id_rol ? 'selected' : '' }}>{{ ucfirst($role->nombre) }}</option>
                @endforeach
            </x-ui.select>
            <label class="flex items-center gap-2 text-sm text-seibi-ink">
                <input name="activo" type="hidden" value="0">
                <input name="activo" type="checkbox" value="1" {{ old('activo', $usuario->activo) ? 'checked' : '' }} class="rounded border-seibi-border">
                Cuenta activa
            </label>
            <div class="flex justify-end gap-3 border-t border-seibi-border pt-5">
                <x-ui.button :href="route('usuarios.index')" variant="neutral">Cancelar</x-ui.button>
                <x-ui.button type="submit">Guardar cambios</x-ui.button>
            </div>
        </form>
    </x-ui.card>

    <x-ui.card class="mx-auto mt-5 max-w-2xl">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="text-sm font-semibold text-seibi-ink">Sesiones abiertas</h2>
                <p class="mt-1 text-sm text-slate-600">
                    @if ($activeSessions === 0)
                        No tiene sesiones abiertas.
                    @else
                        Tiene la cuenta abierta en {{ $activeSessions }} {{ $activeSessions === 1 ? 'dispositivo' : 'dispositivos' }}. Cambiar su contraseña o desactivarlo las cierra automáticamente.
                    @endif
                </p>
            </div>
            @if ($activeSessions > 0)
                <form method="POST" action="{{ route('usuarios.close-sessions', $usuario) }}">
                    @csrf
                    @method('DELETE')
                    <x-ui.button type="submit" variant="secondary" icon="log-out">Cerrar sus sesiones</x-ui.button>
                </form>
            @endif
        </div>
    </x-ui.card>
@endsection
