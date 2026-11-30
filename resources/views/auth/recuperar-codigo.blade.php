@extends('layouts.guest')

@php
    $isCall = $channel === \App\Services\Auth\PasswordRecoveryService::CHANNEL_CALL;
@endphp

@section('title', $isCall ? 'Código por llamada' : 'Código SMS')
@section('icon', $isCall ? 'phone' : 'smartphone')
@section('heading', 'Escribe el código')
@section('description', $isCall
    ? "Contesta la llamada a tu celular: te dictaremos un código de 6 dígitos dos veces. Vence en {$minutes} minutos."
    : "Revisa los SMS de tu celular. El código tiene 6 dígitos y vence en {$minutes} minutos.")

@section('content')
    <form method="POST" action="{{ route('password.code.verify') }}" class="space-y-5" x-data="{ submitting: false }" @submit="submitting = true">
        @csrf
        <div class="space-y-1.5">
            <label for="codigo" class="block text-sm font-semibold text-seibi-ink">Código de verificación</label>
            <input id="codigo" name="codigo" type="text" inputmode="numeric" autocomplete="one-time-code" pattern="\d{6}" maxlength="6" required autofocus
                   aria-invalid="{{ $errors->has('codigo') ? 'true' : 'false' }}" @error('codigo') aria-describedby="codigo-error" @enderror
                   class="ui-input text-center text-2xl font-semibold tracking-[0.5em]" placeholder="••••••">
            @error('codigo')<p id="codigo-error" class="text-xs font-medium text-status-error" role="alert">{{ $message }}</p>@enderror
        </div>

        <x-ui.button type="submit" class="w-full" ::disabled="submitting">Verificar código</x-ui.button>
    </form>

    <div class="mt-6 space-y-3 border-t border-seibi-border pt-5 text-center text-sm text-slate-600">
        <form method="POST" action="{{ route($isCall ? 'password.call.send' : 'password.sms.send') }}">
            @csrf
            <input type="hidden" name="email" value="{{ $email }}">
            {{ $isCall ? '¿No recibiste la llamada?' : '¿No te llegó?' }}
            <button type="submit" class="font-semibold text-seibi-navy underline underline-offset-2">{{ $isCall ? 'Llamar de nuevo' : 'Enviar un código nuevo' }}</button>
        </form>
        <p><a href="{{ route('password.request') }}" class="font-semibold text-seibi-navy underline underline-offset-2">Usar otro método</a></p>
    </div>
@endsection
