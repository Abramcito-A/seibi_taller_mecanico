@extends('layouts.guest')

@section('title', 'Nueva contraseña')
@section('icon', 'lock')
@section('heading', 'Crea tu contraseña nueva')
@section('description', 'Usa al menos 12 caracteres con mayúsculas, minúsculas, números y símbolos. Después podrás iniciar sesión con ella.')

@section('content')
    @error('token')
        <x-ui.alert variant="error" class="mb-5">
            {{ $message }}
            <a href="{{ route('password.request') }}" class="mt-1 block font-semibold underline underline-offset-2">Solicitar otra verificación</a>
        </x-ui.alert>
    @enderror

    <form method="POST" action="{{ route('password.update') }}" class="space-y-5" x-data="{ show: false, submitting: false }" @submit="submitting = true">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">

        <div class="space-y-1.5">
            <label for="email" class="block text-sm font-semibold text-seibi-ink">Cuenta</label>
            <input id="email" name="email" type="email" value="{{ old('email', $email) }}" autocomplete="username" required readonly class="ui-input bg-seibi-workspace text-slate-600">
        </div>

        <div class="space-y-1.5">
            <label for="password" class="block text-sm font-semibold text-seibi-ink">Contraseña nueva</label>
            <div class="relative">
                <input id="password" name="password" :type="show ? 'text' : 'password'" type="password" autocomplete="new-password" minlength="12" maxlength="255" required autofocus
                       aria-invalid="{{ $errors->has('password') ? 'true' : 'false' }}" @error('password') aria-describedby="password-error" @enderror class="ui-input pr-24">
                <button type="button" class="absolute inset-y-1 right-1 inline-flex min-w-20 items-center justify-center rounded-md px-2 text-xs font-semibold text-seibi-navy hover:bg-seibi-workspace" :aria-pressed="show.toString()" @click="show = !show" x-text="show ? 'Ocultar' : 'Mostrar'">Mostrar</button>
            </div>
            @error('password')<p id="password-error" class="text-xs font-medium text-status-error" role="alert">{{ $message }}</p>@enderror
        </div>

        <div class="space-y-1.5">
            <label for="password_confirmation" class="block text-sm font-semibold text-seibi-ink">Confirma la contraseña</label>
            <input id="password_confirmation" name="password_confirmation" :type="show ? 'text' : 'password'" type="password" autocomplete="new-password" minlength="12" maxlength="255" required class="ui-input">
        </div>

        <x-ui.button type="submit" class="w-full" icon="save" ::disabled="submitting">Guardar contraseña</x-ui.button>
    </form>
@endsection
