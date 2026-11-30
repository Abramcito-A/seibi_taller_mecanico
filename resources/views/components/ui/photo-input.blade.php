{{--
    Selector de fotografías con cámara. El comportamiento vive en resources/js/photo-uploader.js.
    Con «descriptions», cada foto pide su descripción en {descriptionName}[i] (por ejemplo, en la recepción).
--}}
@props([
    'name' => 'fotografias',
    'id' => null,
    'label' => 'Fotografías',
    'max' => 5,
    'hint' => null,
    'optional' => false,
    'descriptions' => false,
    'descriptionName' => 'descripciones_fotografias',
])

@php
    $fieldId = $id ?? $name;
    $hintId = $fieldId.'-ayuda';
    $isFull = $max < 1;
    $hint ??= 'JPEG, PNG o WebP · hasta '.$max.' '.($max === 1 ? 'fotografía' : 'fotografías').'.';
@endphp

<div {{ $attributes->class(['space-y-2']) }} data-photo-uploader data-max="{{ $max }}" data-description-name="{{ $descriptionName }}" @if ($descriptions) data-descriptions @endif>
    <label for="{{ $fieldId }}" class="block text-sm font-semibold text-seibi-ink">
        {{ $label }}
        @if ($optional)<span class="font-normal text-slate-500">(opcional)</span>@endif
    </label>

    <div class="flex flex-wrap gap-2">
        <x-ui.button variant="secondary" icon="camera" data-photo-camera :disabled="$isFull">Tomar foto</x-ui.button>
        <x-ui.button variant="neutral" icon="image-plus" data-photo-gallery :disabled="$isFull">Elegir de galería</x-ui.button>
    </div>

    <input id="{{ $fieldId }}" name="{{ $name }}[]" type="file" accept="image/jpeg,image/png,image/webp" multiple class="sr-only" tabindex="-1" aria-describedby="{{ $hintId }}" data-photo-input @disabled($isFull)>
    <input type="file" accept="image/*" capture="environment" class="hidden" tabindex="-1" aria-hidden="true" data-photo-camera-input>

    <div class="space-y-3 rounded-lg border border-seibi-border bg-seibi-workspace p-3" data-photo-webcam hidden>
        <video class="aspect-video w-full rounded-md bg-seibi-navy object-cover" autoplay playsinline muted data-photo-webcam-video></video>
        <p class="text-xs text-slate-600" data-photo-webcam-status aria-live="polite"></p>
        <div class="flex flex-wrap justify-end gap-2">
            <x-ui.button variant="neutral" data-photo-webcam-close>Cerrar cámara</x-ui.button>
            <x-ui.button variant="secondary" icon="camera" data-photo-webcam-capture>Capturar</x-ui.button>
        </div>
    </div>

    <p id="{{ $hintId }}" class="text-xs leading-5 text-slate-500">{{ $hint }} Las fotos se reducen automáticamente antes de subirlas.</p>
    <p class="text-xs font-semibold text-slate-600" data-photo-count aria-live="polite">0 fotografías seleccionadas.</p>
    <p class="text-xs font-medium text-status-error" data-photo-feedback role="alert" hidden></p>
    <div @class([
        'grid gap-3',
        'grid-cols-1 sm:grid-cols-2 lg:grid-cols-3' => $descriptions,
        'grid-cols-2 sm:grid-cols-3' => ! $descriptions,
    ]) data-photo-preview></div>

    @error($name)<p class="text-xs font-medium text-status-error" role="alert">{{ $message }}</p>@enderror
    @error($name.'.*')<p class="text-xs font-medium text-status-error" role="alert">{{ $message }}</p>@enderror
    {{ $slot }}
</div>
