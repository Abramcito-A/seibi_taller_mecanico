@extends('layouts.guest')

@section('title', 'Pregunta secreta')
@section('icon', 'key-round')
@section('heading', 'Responde tu pregunta secreta')
@section('description', 'No importan mayúsculas, acentos ni espacios extra.')

@section('content')
    <form method="POST" action="{{ route('password.question.answer') }}" class="space-y-5" x-data="{ submitting: false }" @submit="submitting = true">
        @csrf
        <div class="rounded-lg border border-seibi-border bg-seibi-workspace px-4 py-3">
            <p class="text-xs font-semibold uppercase text-slate-500">Tu pregunta</p>
            <p class="mt-1 text-sm font-semibold text-seibi-ink">{{ $question }}</p>
        </div>

        <div class="space-y-1.5">
            <label for="respuesta" class="block text-sm font-semibold text-seibi-ink">Respuesta</label>
            <input id="respuesta" name="respuesta" type="text" autocomplete="off" maxlength="150" required autofocus
                   aria-invalid="{{ $errors->has('respuesta') ? 'true' : 'false' }}" @error('respuesta') aria-describedby="respuesta-error" @enderror class="ui-input">
            @error('respuesta')<p id="respuesta-error" class="text-xs font-medium text-status-error" role="alert">{{ $message }}</p>@enderror
        </div>

        <x-ui.button type="submit" class="w-full" ::disabled="submitting">Comprobar respuesta</x-ui.button>
    </form>

    <p class="mt-6 border-t border-seibi-border pt-5 text-center text-sm">
        <a href="{{ route('password.request') }}" class="font-semibold text-seibi-navy underline underline-offset-2">Usar otro método</a>
    </p>
@endsection
