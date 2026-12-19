@props([
    'selected' => null,
    'removable' => false,
    'color' => 'accent',
    'size' => 'md',
    'type' => 'button',
    'removeLabel' => 'Удалить',
    'removeAttributes' => [],
])

@php
    $colors = \Anzims\Satura\Support\Colors::map();
    $palette = $colors[$color] ?? $colors['accent'];

    $sizes = [
        'xs' => 'gap-1 px-2 py-0.5 text-ui-2xs',
        'sm' => 'gap-1 px-2.5 py-1 text-ui-xs',
        'md' => 'gap-1.5 px-3 py-1 text-ui-sm',
        'lg' => 'gap-1.5 px-3.5 py-1.5 text-ui-sm',
    ];
    $iconSizes = [
        'xs' => '3xs',
        'sm' => '2xs',
        'md' => '2xs',
        'lg' => 'xs',
    ];
    $sizeKey = array_key_exists($size, $sizes) ? $size : 'md';

    $isSelected = (bool) $selected;
    $tone = $isSelected
        ? trim('border-transparent '.$palette['solid'])
        : 'border-ui-border bg-ui-surface text-ui-fg hover:bg-ui-bg';

    $base = [
        'inline-flex max-w-full items-center rounded-full border font-medium transition-colors',
        'focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ui-accent',
        'disabled:pointer-events-none disabled:opacity-50',
        $sizes[$sizeKey],
        $tone,
    ];

    $attrString = static function (array $attributes): string {
        $out = '';

        foreach ($attributes as $name => $value) {
            if ($value === null || $value === false) {
                continue;
            }

            if (is_array($value)) {
                $value = implode(' ', array_filter($value));
            }

            $out .= ' '.$name.'="'.e($value === true ? $name : (string) $value).'"';
        }

        return $out;
    };
@endphp

@if ($removable)
    @php
        $rootAttributes = $attributes->only(['class', 'style', 'id', 'wire:key']);
        $actionAttributes = $attributes->except(['class', 'style', 'id', 'wire:key']);

        $removeList = is_array($removeAttributes) ? $removeAttributes : [];
        $removeClass = '';

        if (isset($removeList['class'])) {
            $removeClass = is_array($removeList['class'])
                ? implode(' ', array_filter($removeList['class']))
                : trim((string) $removeList['class']);
            unset($removeList['class']);
        }

        $hasRemoveClick = false;

        foreach ($removeList as $removeName => $removeValue) {
            if (str_starts_with((string) $removeName, 'x-on:click')) {
                $hasRemoveClick = true;
                break;
            }
        }

        if (! $hasRemoveClick) {
            $removeList['x-on:click'] = "\$dispatch('chip-remove')";
        }
    @endphp
    <span {{ $rootAttributes->class($base) }}>
        <button
            type="{{ $type }}"
            @if ($selected !== null) aria-pressed="{{ $isSelected ? 'true' : 'false' }}" @endif
            {{ $actionAttributes->class(['inline-flex cursor-pointer items-center rounded-full bg-transparent text-inherit focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ui-accent disabled:pointer-events-none disabled:opacity-50']) }}
        >{{ $slot }}</button>
        <button
            type="button"
            aria-label="{{ $removeLabel }}"
            class="inline-flex shrink-0 cursor-pointer items-center justify-center rounded-full transition-opacity hover:opacity-70 focus-visible:outline-2 focus-visible:outline-offset-1 focus-visible:outline-ui-accent disabled:pointer-events-none disabled:opacity-50{{ $removeClass !== '' ? ' '.$removeClass : '' }}"
            {!! $attrString($removeList) !!}
        ><x-sat::icon name="x-mark" :size="$iconSizes[$sizeKey]" /></button>
    </span>
@else
    <button
        type="{{ $type }}"
        @if ($selected !== null) aria-pressed="{{ $isSelected ? 'true' : 'false' }}" @endif
        {{ $attributes->class($base) }}
    >{{ $slot }}</button>
@endif
