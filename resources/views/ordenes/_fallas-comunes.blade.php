{{-- Fallas frecuentes del catálogo: cada clic agrega o quita su línea en «Falla o servicio reportado». --}}
@if ($fallasComunes->isNotEmpty())
    <div class="mb-3"
        x-data="{
            field: null,
            tick: 0,
            lines() { return (this.field?.value || '').split('\n').map(line => line.trim()).filter(line => line !== ''); },
            has(name) { return this.tick >= 0 && this.lines().includes(name); },
            toggle(name) {
                const current = this.lines();
                this.field.value = (current.includes(name) ? current.filter(line => line !== name) : [...current, name]).join('\n');
                this.field.dispatchEvent(new Event('input', { bubbles: true }));
            },
        }"
        x-init="field = $el.closest('form').querySelector('[name=descripcion_problema]'); field?.addEventListener('input', () => tick++)">
        <p class="mb-1.5 text-sm font-semibold text-seibi-ink">Fallas comunes <span class="font-normal text-slate-500">· toca para agregarlas</span></p>
        <div class="flex flex-wrap gap-2" role="group" aria-label="Fallas comunes">
            @foreach ($fallasComunes as $falla)
                <button type="button"
                    class="rounded-full border px-3 py-1.5 text-xs font-semibold transition"
                    :class="has(@js($falla->nombre)) ? 'border-seibi-navy bg-seibi-navy text-white' : 'border-seibi-border bg-white text-slate-600 hover:bg-seibi-workspace'"
                    :aria-pressed="has(@js($falla->nombre)).toString()"
                    @click="toggle(@js($falla->nombre))">{{ $falla->nombre }}</button>
            @endforeach
        </div>
    </div>
@endif
