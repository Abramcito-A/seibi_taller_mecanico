@props([
    'name',
    'label',
    'id' => null,
    'type' => 'text',
    'value' => null,
    'hint' => null,
    'required' => false,
])

@php
    $fieldId = $id ?? $name;
    $hasError = $errors->has($name);
@endphp

<div class="space-y-1.5">
    <label for="{{ $fieldId }}" class="block text-sm font-semibold text-seibi-ink">
        {{ $label }}
        @if ($required)<span class="text-status-error" aria-hidden="true">*</span><span class="sr-only"> (obligatorio)</span>@endif
    </label>
    @if ($type === 'password')
        {{-- Las contraseñas nunca se vuelven a llenar; «Mostrar» permite revisar lo escrito antes de guardar. --}}
        <div class="relative" x-data="{ visible: false }">
            <input id="{{ $fieldId }}" name="{{ $name }}" type="password" :type="visible ? 'text' : 'password'" @if ($required) required @endif aria-invalid="{{ $hasError ? 'true' : 'false' }}" @if ($hasError) aria-describedby="{{ $fieldId }}-error" @elseif ($hint) aria-describedby="{{ $fieldId }}-hint" @endif {{ $attributes->class(['ui-input pr-24']) }}>
            <button type="button" class="absolute inset-y-1 right-1 inline-flex min-w-20 items-center justify-center gap-1.5 rounded-md px-2 text-xs font-semibold text-seibi-navy transition hover:bg-seibi-workspace focus-visible:outline-2 focus-visible:outline-offset-1 focus-visible:outline-seibi-navy" aria-controls="{{ $fieldId }}" :aria-pressed="visible.toString()" :aria-label="visible ? 'Ocultar {{ Str::lower($label) }}' : 'Mostrar {{ Str::lower($label) }}'" @click="visible = !visible">
                <i x-show="!visible" data-lucide="eye" class="size-4" aria-hidden="true"></i>
                <i x-cloak x-show="visible" data-lucide="eye-off" class="size-4" aria-hidden="true"></i>
                <span x-text="visible ? 'Ocultar' : 'Mostrar'">Mostrar</span>
            </button>
        </div>
    @else
        <input id="{{ $fieldId }}" name="{{ $name }}" type="{{ $type }}" value="{{ old($name, $value) }}" @if ($required) required @endif aria-invalid="{{ $hasError ? 'true' : 'false' }}" @if ($hasError) aria-describedby="{{ $fieldId }}-error" @elseif ($hint) aria-describedby="{{ $fieldId }}-hint" @endif {{ $attributes->class(['ui-input']) }}>
    @endif
    @if ($hint && ! $hasError)<p id="{{ $fieldId }}-hint" class="text-xs text-slate-500">{{ $hint }}</p>@endif
    @error($name)<p id="{{ $fieldId }}-error" class="text-xs font-medium text-status-error" role="alert">{{ $message }}</p>@enderror
</div>