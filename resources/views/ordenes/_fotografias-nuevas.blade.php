{{-- Fotografías nuevas de la recepción: cada una lleva su propia descripción (rasguño, golpe, testigo encendido...). --}}
@php $totalHint ??= 'hasta '.$maxNew.' fotografías'; @endphp
<x-ui.photo-input
    id="fotografias"
    :label="$label"
    :max="$maxNew"
    optional
    descriptions
    :hint="'JPEG, PNG o WebP · '.$totalHint.'. Escribe en cada foto qué muestra, por ejemplo «Rasguño en puerta trasera izquierda».'"
>
    @if ($errors->has('descripciones_fotografias.*'))
        <p class="text-xs font-medium text-status-error" role="alert">{{ $errors->first('descripciones_fotografias.*') }} Por seguridad el navegador no conserva las fotos: vuelve a seleccionarlas.</p>
    @endif
</x-ui.photo-input>
