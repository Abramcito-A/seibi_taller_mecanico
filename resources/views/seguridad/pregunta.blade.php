@extends('layouts.app')

@section('title', 'Pregunta secreta')

@section('content')
    <x-ui.page-header
        title="Pregunta secreta"
        description="Elige una pregunta y su respuesta. Solo tú la conocerás y te servirá para recuperar tu cuenta si olvidas la contraseña. Después solo el administrador puede pedirte que la cambies."
    />

    <x-ui.card class="mx-auto max-w-2xl">
        <form method="POST" action="{{ route('security-question.update') }}" class="space-y-5">
            @csrf
            @method('PUT')

            <x-ui.select name="pregunta_secreta" label="Pregunta" required>
                <option value="">Elige una pregunta</option>
                @foreach ($questions as $question)
                    <option value="{{ $question }}" @selected(old('pregunta_secreta') === $question)>{{ $question }}</option>
                @endforeach
            </x-ui.select>

            <x-ui.input name="respuesta_secreta" label="Respuesta" type="password" required minlength="3" maxlength="150" autocomplete="off"
                        hint="Elige algo que recuerdes y que otras personas no puedan adivinar. No importan mayúsculas ni acentos." />
            <x-ui.input name="respuesta_secreta_confirmation" label="Confirma la respuesta" type="password" required minlength="3" maxlength="150" autocomplete="off" />

            <div class="flex justify-end border-t border-seibi-border pt-5">
                <x-ui.button type="submit" icon="save">Guardar pregunta</x-ui.button>
            </div>
        </form>
    </x-ui.card>
@endsection
