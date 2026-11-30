@extends('layouts.guest')

@section('title', 'Recuperar contraseña')
@section('heading', '¿Olvidaste tu contraseña?')
@section('description', 'Elige cómo quieres comprobar que eres tú y escribe el correo de tu cuenta.')

@section('content')
    @php
        $methods = [
            'correo' => ['label' => 'Correo electrónico', 'hint' => 'Te enviamos un enlace para crear una contraseña nueva.', 'icon' => 'mail', 'action' => route('password.email'), 'submit' => 'Enviar enlace'],
            'sms' => ['label' => 'Mensaje SMS', 'hint' => 'Te enviamos un código de 6 dígitos a tu celular registrado.', 'icon' => 'smartphone', 'action' => route('password.sms.send'), 'submit' => 'Enviar código'],
            'llamada' => ['label' => 'Llamada telefónica', 'hint' => 'Te llamamos a tu celular registrado y te dictamos un código de 6 dígitos.', 'icon' => 'phone', 'action' => route('password.call.send'), 'submit' => 'Llamarme'],
            'pregunta' => ['label' => 'Pregunta secreta', 'hint' => 'Responde la pregunta que elegiste al entrar por primera vez.', 'icon' => 'key-round', 'action' => route('password.question.start'), 'submit' => 'Continuar'],
        ];
        $selected = array_key_exists($method, $methods) ? $method : 'correo';
    @endphp

    <form method="POST" action="{{ $methods[$selected]['action'] }}" class="space-y-5"
          x-data="{ method: @js($selected), methods: @js(collect($methods)->map(fn ($m) => ['action' => $m['action'], 'submit' => $m['submit']])), submitting: false }"
          :action="methods[method].action" @submit="submitting = true">
        @csrf
        <input type="hidden" name="metodo" :value="method" value="{{ $selected }}">

        <fieldset class="space-y-2">
            <legend class="mb-2 text-sm font-semibold text-seibi-ink">Método de recuperación</legend>
            @foreach ($methods as $key => $item)
                <label class="flex cursor-pointer items-start gap-3 rounded-lg border border-seibi-border p-3 transition has-checked:border-seibi-navy has-checked:bg-seibi-workspace has-focus-visible:outline-2 has-focus-visible:outline-seibi-navy">
                    <input type="radio" name="metodo_opcion" value="{{ $key }}" x-model="method" class="sr-only" @checked($selected === $key)>
                    <span class="grid size-9 shrink-0 place-items-center rounded-lg bg-white text-seibi-navy ring-1 ring-seibi-border">
                        <i data-lucide="{{ $item['icon'] }}" class="size-4" aria-hidden="true"></i>
                    </span>
                    <span class="min-w-0">
                        <span class="block text-sm font-semibold text-seibi-ink">{{ $item['label'] }}</span>
                        <span class="block text-xs leading-5 text-slate-500">{{ $item['hint'] }}</span>
                    </span>
                </label>
            @endforeach
        </fieldset>

        <div class="space-y-1.5">
            <label for="email" class="block text-sm font-semibold text-seibi-ink">Correo de tu cuenta</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" inputmode="email" required autofocus aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}" @error('email') aria-describedby="email-error" @enderror class="ui-input">
            @error('email')<p id="email-error" class="text-xs font-medium text-status-error" role="alert">{{ $message }}</p>@enderror
        </div>

        <x-ui.button type="submit" class="w-full" ::disabled="submitting">
            <span x-text="submitting ? 'Procesando…' : methods[method].submit">{{ $methods[$selected]['submit'] }}</span>
        </x-ui.button>
    </form>
@endsection
