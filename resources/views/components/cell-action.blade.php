@props([
    'position' => 'right',
    'z' => 20,
    'offset' => '0.25rem',
    'interactive' => true,
    'block' => false,
    'items' => [],
])

@php
    $positions = [
        'right' => 'right',
        'end' => 'right',
        'left' => 'left',
        'start' => 'left',
        'center' => 'center',
        'inset' => 'center',
        'overlay' => 'center',
    ];
    $pos = $positions[(string) $position] ?? 'right';
    $zIndex = (int) $z;
    $interactive = filter_var($interactive, FILTER_VALIDATE_BOOLEAN);
    $block = filter_var($block, FILTER_VALIDATE_BOOLEAN);

    $offsetValue = trim((string) $offset);

    if ($offsetValue === '') {
        $offsetValue = '0.25rem';
    } elseif ($offsetValue === 'none') {
        $offsetValue = '0';
    } elseif (is_numeric($offsetValue)) {
        $offsetValue = (int) $offsetValue.'px';
    }

    $transition = 'transition: opacity 120ms ease;';

    if ($pos === 'left') {
        $overlayBase = 'position: absolute; right: 100%; top: 50%; transform: translateY(-50%); z-index: '.$zIndex
            .'; display: flex; align-items: center; gap: 0.25rem; padding-right: '.$offsetValue
            .'; white-space: nowrap; '.$transition;
    } elseif ($pos === 'center') {
        $overlayBase = 'position: absolute; inset: 0; z-index: '.$zIndex
            .'; display: flex; align-items: center; justify-content: center; gap: 0.25rem; '.$transition;
    } else {
        $overlayBase = 'position: absolute; left: 100%; top: 50%; transform: translateY(-50%); z-index: '.$zIndex
            .'; display: flex; align-items: center; gap: 0.25rem; padding-left: '.$offsetValue
            .'; white-space: nowrap; '.$transition;
    }

    // Справа/слева внешняя обёртка ловит курсор в зазоре между содержимым
    // и кнопками; по центру пропускает клики мимо самих действий к ячейке.
    $outerPointer = $interactive && in_array($pos, ['right', 'left'], true) ? 'auto' : 'none';
    $overlayShown = $overlayBase.' opacity: 1; visibility: visible; pointer-events: '.$outerPointer.';';
    $overlayHidden = $overlayBase.' opacity: 0; visibility: hidden; pointer-events: none;';

    $escapeJs = static fn (string $value): string => str_replace(['\\', "'", "\r", "\n"], ['\\\\', "\\'", '', ''], $value);

    $rootStyle = 'position: relative; display: '.($block ? 'flex' : 'inline-flex').'; align-items: center;'
        .($block ? ' width: 100%; min-height: 1.25rem;' : '');
    $userStyle = $attributes->get('style');

    if (is_string($userStyle) && trim($userStyle) !== '') {
        $rootStyle = trim($rootStyle.' '.$userStyle);
    }

    $rootAttributes = $attributes->except('style');

    $renderAttributes = static function (array $attributes): string {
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

    $colors = \Anzims\Satura\Support\Colors::map();
    $itemList = is_array($items) ? array_values($items) : [];
@endphp

<span
    x-data="{ shown: false }"
    x-on:mouseenter="shown = true"
    x-on:mouseleave="shown = false"
    x-on:focusin="shown = true"
    x-on:focusout="if (! $event.currentTarget.contains($event.relatedTarget)) { shown = false; }"
    data-sat-cell-action
    data-position="{{ $pos }}"
    :data-active="shown ? '1' : null"
    style="{{ $rootStyle }}"
    {{ $rootAttributes }}
>
    {{ $slot }}
    <span
        data-sat-cell-actions
        style="{!! e($overlayHidden) !!}"
        :style="shown ? '{!! e($escapeJs($overlayShown)) !!}' : '{!! e($escapeJs($overlayHidden)) !!}'"
    >
        <span
            data-sat-cell-actions-inner
            style="display: inline-flex; align-items: center; gap: 0.25rem; pointer-events: {{ $interactive ? 'auto' : 'none' }};"
        >
            @if ($itemList !== [])
                @foreach ($itemList as $item)
                    @php
                        if (! is_array($item)) {
                            $item = ['label' => (string) $item];
                        }

                        $itemText = isset($item['text']) ? (string) $item['text'] : null;
                        $itemIcon = $item['icon'] ?? null;
                        $itemLabel = $item['label'] ?? ($item['tooltip'] ?? null);
                        $itemTooltip = $item['tooltip'] ?? $item['label'] ?? null;

                        if ($itemTooltip === true) {
                            $itemTooltip = $itemLabel;
                        }

                        $itemPlacement = (string) ($item['placement'] ?? 'top');
                        $itemSize = (string) ($item['size'] ?? '2xs');
                        $itemVariant = (string) ($item['variant'] ?? 'ghost');
                        $itemColor = (string) ($item['color'] ?? 'accent');
                        $palette = $colors[$itemColor] ?? $colors['accent'];
                        $tone = $palette[$itemVariant] ?? $palette['ghost'];
                        $itemAttrs = is_array($item['attributes'] ?? null) ? $item['attributes'] : [];

                        if (isset($item['click']) && ! array_key_exists('x-on:click', $itemAttrs)) {
                            $itemAttrs['x-on:click'] = $item['click'];
                        }

                        if (isset($item['wireClick']) && ! array_key_exists('wire:click', $itemAttrs)) {
                            $itemAttrs['wire:click'] = $item['wireClick'];
                        }

                        $itemHref = $item['href'] ?? null;
                        $isLink = $itemHref !== null && $itemHref !== '';

                        $buttonBase = $itemText !== null && $itemText !== ''
                            ? 'inline-flex items-center justify-center font-medium transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 disabled:pointer-events-none disabled:opacity-50 '
                                .$tone.' '.\Anzims\Satura\Support\Sizes::controlFor($itemSize).' '
                                .\Anzims\Satura\Support\Sizes::radiusFor($itemSize).' '
                                .\Anzims\Satura\Support\Sizes::paddingFor($itemSize)
                            : 'inline-flex items-center justify-center focus-visible:outline-2 focus-visible:outline-offset-2 disabled:pointer-events-none disabled:opacity-50 '
                                .$tone.' '.\Anzims\Satura\Support\Sizes::squareFor($itemSize).' '
                                .\Anzims\Satura\Support\Sizes::radiusFor($itemSize);

                        if (isset($itemAttrs['class'])) {
                            $buttonBase = trim($buttonBase.' '.(is_array($itemAttrs['class'])
                                ? implode(' ', array_filter($itemAttrs['class']))
                                : (string) $itemAttrs['class']));
                            unset($itemAttrs['class']);
                        }

                        $hasItemAria = array_key_exists('aria-label', $itemAttrs);
                        $showTooltip = $itemTooltip !== null && $itemTooltip !== false && $itemTooltip !== '';
                    @endphp
                    @php
                        $itemAttrString = $renderAttributes($itemAttrs);
                        $itemData = [
                            'isLink' => $isLink,
                            'href' => $itemHref,
                            'class' => $buttonBase,
                            'label' => $itemLabel,
                            'hasAria' => $hasItemAria,
                            'attrs' => $itemAttrString,
                            'icon' => $itemIcon,
                            'size' => $itemSize,
                            'text' => $itemText,
                        ];
                    @endphp
                    @if ($showTooltip)
                        <x-sat::tooltip
                            :text="(string) $itemTooltip"
                            :placement="$itemPlacement"
                            :max-width="$item['maxWidth'] ?? 'sm'"
                            :bg-opacity="$item['bgOpacity'] ?? 100"
                        >
                            @include('satura::components.cell-action.item', $itemData)
                        </x-sat::tooltip>
                    @else
                        @include('satura::components.cell-action.item', $itemData)
                    @endif
                @endforeach
            @else
                {{ $actions ?? '' }}
            @endif
        </span>
    </span>
</span>
