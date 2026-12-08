<x-ui.card>
    <form method="POST" action="{{ $formAction }}" class="space-y-6" data-cotizacion-form
        data-search-url="{{ $searchUrl }}"
        data-details-url="{{ $detailsUrl ?? '' }}"
        data-offer-add-url="{{ $offerAddUrl ?? '' }}"
        data-field-labels="{{ json_encode(\App\Models\DetalleCotizacion::CONCEPT_FIELD_LABELS) }}">
        @csrf
        @if ($method !== 'POST')
            @method($method)
        @endif
        @isset($cotizacion)
            <input type="hidden" name="revision" value="{{ old('revision', $cotizacion->revision ?? 1) }}" data-revision-input>
        @endisset
        <input type="hidden" name="submission_token" value="{{ (string) \Illuminate\Support\Str::uuid() }}">
        @error('revision')<x-ui.alert variant="error">{{ $message }}</x-ui.alert>@enderror

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="titulo" class="mb-2 block text-sm font-semibold text-seibi-ink">Nombre del trabajo</label>
                <input id="titulo" name="titulo" value="{{ old('titulo', $cotizacion->titulo ?? '') }}" required maxlength="150" class="w-full rounded-lg border border-seibi-border bg-white px-3 py-2.5 text-sm text-seibi-ink focus:border-seibi-navy focus:outline-none focus:ring-2 focus:ring-seibi-navy/15">
                @error('titulo')<p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="tipo" class="mb-2 block text-sm font-semibold text-seibi-ink">Tipo de trabajo</label>
                <select id="tipo" name="tipo" required class="w-full rounded-lg border border-seibi-border bg-white px-3 py-2.5 text-sm text-seibi-ink focus:border-seibi-navy focus:outline-none focus:ring-2 focus:ring-seibi-navy/15">
                    @foreach ($workTypes as $workType)
                        <option value="{{ $workType }}" @selected(old('tipo', $cotizacion->tipo ?? 'reparacion') === $workType)>{{ \App\Models\Cotizacion::WORK_TYPE_LABELS[$workType] ?? $workType }}</option>
                    @endforeach
                </select>
                @error('tipo')<p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
        </div>

        <div>
            <label for="descripcion" class="mb-2 block text-sm font-semibold text-seibi-ink">Descripción</label>
            <textarea id="descripcion" name="descripcion" rows="3" maxlength="2000" class="w-full rounded-lg border border-seibi-border bg-white px-3 py-2.5 text-sm text-seibi-ink focus:border-seibi-navy focus:outline-none focus:ring-2 focus:ring-seibi-navy/15">{{ old('descripcion', $cotizacion->descripcion ?? '') }}</textarea>
            @error('descripcion')<p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>

        <div class="rounded-lg border border-seibi-border bg-seibi-workspace/30 p-4" data-part-search>
            <label for="part-search-input" class="mb-2 block text-sm font-semibold text-seibi-ink">Buscar refacción</label>
            {{-- Campo y botón en la misma línea; Enter busca en lugar de enviar el formulario de la cotización. --}}
            <div class="flex flex-col gap-2 sm:flex-row sm:items-stretch">
                <input id="part-search-input" type="search" maxlength="150" placeholder="Ej. balatas delanteras" enterkeyhint="search" class="min-h-11 w-full flex-1 rounded-lg border border-seibi-border bg-white px-3 py-2.5 text-sm text-seibi-ink focus:border-seibi-navy focus:outline-none focus:ring-2 focus:ring-seibi-navy/15">
                <x-ui.button type="button" variant="secondary" icon="search" class="min-h-11 shrink-0 sm:px-5" data-search-parts>Buscar ofertas</x-ui.button>
            </div>
            <p class="mt-1.5 text-xs text-slate-500">Búsqueda automática para {{ $orden->vehiculo->marca }} {{ $orden->vehiculo->modelo }} {{ $orden->vehiculo->anio }}{{ $orden->vehiculo->version ? ' · '.$orden->vehiculo->version : '' }}. Presiona Enter para buscar.</p>
            <fieldset class="mt-3 flex flex-wrap gap-4" aria-label="Modalidad de búsqueda">
                <label class="flex items-center gap-2 text-sm">
                    <input type="radio" name="search_mode" value="compatible" checked class="text-seibi-navy">
                    Buscar para este vehículo
                </label>
                <label class="flex items-center gap-2 text-sm">
                    <input type="radio" name="search_mode" value="general" class="text-seibi-navy">
                    Búsqueda general
                </label>
            </fieldset>
            <p class="mt-3 hidden text-sm text-slate-600" data-search-status role="status" aria-live="polite"></p>
            <p class="mt-2 hidden text-xs text-slate-500" data-search-summary></p>
            <p class="mt-3 hidden text-xs text-amber-800" data-search-warning>La compatibilidad nunca se confirma automáticamente: el proveedor no entrega datos de aplicación vehicular. Verifica número de parte o aplicación antes de autorizar el presupuesto.</p>
            <div class="mt-4 grid gap-3 sm:grid-cols-2 lg:grid-cols-3" data-search-results></div>
            <button type="button" class="mt-3 hidden text-xs font-semibold text-seibi-navy hover:underline" data-toggle-uncertain></button>
            <div class="mt-3 hidden grid gap-3 sm:grid-cols-2 lg:grid-cols-3" data-uncertain-results></div>
        </div>

        <div id="conceptos" class="scroll-mt-6">
            <div class="mb-3 flex items-center justify-between gap-3">
                <div><h2 class="text-sm font-semibold text-seibi-ink">Conceptos</h2><p class="text-xs text-slate-500">Piezas, servicios, mano de obra u otros conceptos.</p></div>
                <x-ui.button type="button" variant="secondary" size="compact" data-add-detail>Agregar concepto</x-ui.button>
            </div>
            @error('detalles')<p class="mb-3 text-sm text-red-600">{{ $message }}</p>@enderror

            <div class="space-y-3" data-detail-list>
                @php
                    $oldDetails = old('detalles');
                    if ($oldDetails === null && isset($cotizacion)) {
                        $oldDetails = $cotizacion->detalles->map(fn ($detail) => $detail->only(['id_detalle', 'proveedor', ...\App\Models\DetalleCotizacion::EDITABLE_FIELDS]))->all();
                    }
                    $oldDetails = $oldDetails ?: [['tipo_concepto' => 'pieza', 'descripcion' => '', 'cantidad' => '1.00', 'precio_unitario' => '0.00']];
                @endphp
                @foreach ($oldDetails as $index => $detail)
                    @include('cotizaciones._detail-row', ['detail' => $detail, 'index' => $index])
                @endforeach
            </div>
        </div>

        <div class="flex flex-col items-end border-t border-seibi-border pt-5 sm:flex-row sm:justify-end sm:gap-6">
            <dl class="grid min-w-64 grid-cols-2 gap-x-6 gap-y-2 text-sm">
                <dt class="font-semibold text-slate-600">Subtotal</dt><dd class="text-right font-semibold text-seibi-ink" data-subtotal>$ 0.00 MXN</dd>
                <dt class="text-base font-bold text-seibi-ink">Total</dt><dd class="text-right text-base font-bold text-seibi-ink" data-total>$ 0.00 MXN</dd>
            </dl>
        </div>

        <div>
            <label for="observaciones" class="mb-2 block text-sm font-semibold text-seibi-ink">Observaciones</label>
            <textarea id="observaciones" name="observaciones" rows="4" maxlength="5000" class="w-full rounded-lg border border-seibi-border bg-white px-3 py-2.5 text-sm text-seibi-ink focus:border-seibi-navy focus:outline-none focus:ring-2 focus:ring-seibi-navy/15">{{ old('observaciones', $cotizacion->observaciones ?? '') }}</textarea>
            @error('observaciones')<p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>

        <div class="flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
            <x-ui.button :href="$cancelUrl" variant="neutral">Cancelar</x-ui.button>
            <x-ui.button type="submit" icon="save" data-submit-quotation>{{ $submitLabel }}</x-ui.button>
        </div>
    </form>
</x-ui.card>

<template data-detail-template>
    @include('cotizaciones._detail-row', ['detail' => ['tipo_concepto' => 'pieza', 'descripcion' => '', 'cantidad' => '1.00', 'precio_unitario' => '0.00'], 'index' => '__INDEX__'])
</template>
