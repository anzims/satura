@props([
    'default' => null,
    'active' => null,
])

@php
    $controlled = $active !== null;
    $initial = $controlled ? (string) $active : (string) $default;
    $key = str_replace("'", "\\'", $initial);
@endphp

@if ($controlled)
<div
    x-data="{
        active: '{{ $key }}',
        observer: null,
        syncActive() {
            const next = this.$el.dataset.active;
            if (next !== undefined && next !== this.active) {
                this.active = next;
            }
        },
        init() {
            this.observer = new MutationObserver(() => this.syncActive());
            this.observer.observe(this.$el, { attributes: true, attributeFilter: ['data-active'] });
        },
        destroy() {
            this.observer?.disconnect();
        },
    }"
    data-active="{{ $initial }}"
    {{ $attributes->class(['grid']) }}
>
@else
<div x-data="{ active: '{{ $key }}' }" {{ $attributes->class(['grid']) }}>
@endif
    <div role="tablist" class="flex flex-wrap items-center gap-1 border-b border-ui-border">
        {{ $triggers ?? '' }}
    </div>

    <div class="pt-3">
        {{ $slot }}
    </div>
</div>
