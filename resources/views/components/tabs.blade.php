@props([
    'default' => null,
    'active' => null,
    'gap' => 'sm',
    'wrap' => true,
])

@php
    $controlled = $active !== null;
    $initial = $controlled ? (string) $active : (string) $default;
    $key = str_replace("'", "\\'", $initial);

    $gaps = [
        'none' => 'gap-0',
        'xs' => 'gap-0.5',
        'sm' => 'gap-1',
        'md' => 'gap-2',
        'lg' => 'gap-3',
    ];
    $gapClass = $gaps[$gap] ?? $gaps['sm'];
    $wrapClass = filter_var($wrap, FILTER_VALIDATE_BOOLEAN) ? 'flex-wrap' : 'flex-nowrap overflow-x-auto overflow-y-hidden whitespace-nowrap';
@endphp

@if ($controlled)
<div
    x-data="{
        active: '',
        observer: null,
        syncActive() {
            const next = this.$el.dataset.active;
            if (next !== undefined && next !== this.active) {
                this.active = next;
            }
        },
        init() {
            this.active = this.$el.dataset.active ?? '';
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
    <div role="tablist" class="flex {{ $wrapClass }} items-center {{ $gapClass }} border-b border-ui-border">
        {{ $triggers ?? '' }}
    </div>

    <div class="pt-3">
        {{ $slot }}
    </div>
</div>
