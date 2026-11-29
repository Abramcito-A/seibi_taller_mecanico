@extends('layouts.guest')

@php
    $isSms = $channel === \App\Services\Auth\TwoFactorService::CHANNEL_SMS;
@endphp

@section('title', 'Verificación en dos pasos')
@section('icon', 'shield-check')
@section('heading', 'Verifica que eres tú')
@section('description', ($isSms ? 'Enviamos un código de 6 dígitos por SMS a tu celular ' : 'Enviamos un código de 6 dígitos a tu correo ').$destination.". Vence en {$minutes} minutos.")

@section('content')
    <form method="POST" action="{{ route('login.two-factor.verify') }}" class="space-y-5" x-data="{ submitting: false }" @submit="submitting = true">
        @csrf
        <div class="space-y-1.5">
            <label for="codigo" class="block text-sm font-semibold text-seibi-ink">Código de verificación</label>
            <input id="codigo" name="codigo" type="text" inputmode="numeric" autocomplete="one-time-code" pattern="\d{6}" maxlength="6" required autofocus
                   aria-invalid="{{ $errors->has('codigo') ? 'true' : 'false' }}" @error('codigo') aria-describedby="codigo-error" @enderror
                   class="ui-input text-center text-2xl font-semibold tracking-[0.5em]" placeholder="••••••">
            @error('codigo')<p id="codigo-error" class="text-xs font-medium text-status-error" role="alert">{{ $message }}</p>@enderror
        </div>

        <x-ui.button type="submit" class="w-full" ::disabled="submitting">
            <span x-text="submitting ? 'Verificando…' : 'Entrar'">Entrar</span>
        </x-ui.button>
    </form>

    <div class="mt-6 space-y-3 border-t border-seibi-border pt-5 text-center text-sm text-slate-600">
        <p>¿No te llegó?</p>
        <div class="flex flex-wrap justify-center gap-2">
            @foreach ($channels as $option)
                <form method="POST" action="{{ route('login.two-factor.resend') }}">
                    @csrf
                    <input type="hidden" name="canal" value="{{ $option }}">
                    <x-ui.button type="submit" variant="neutral" :icon="$option === 'sms' ? 'smartphone' : 'mail'">
                        {{ $option === $channel ? 'Reenviar' : 'Enviar' }} {{ $option === 'sms' ? 'por SMS' : 'al correo' }}
                    </x-ui.button>
                </form>
            @endforeach
        </div>
    </div>
@endsection
