@props([
    'name' => null,
    'color' => 'accent',
    'textColor' => false,
    'tone' => null,
    'activeClass' => null,
    'inactiveClass' => null,
    'padding' => 'md',
])

@php
    $key = str_replace("'", "\\'", (string) $name);

    $paddings = [
        'xs' => 'px-1.5 py-1',
        'sm' => 'px-2 py-1.5',
        'md' => 'px-3 py-2',
        'lg' => 'px-4 py-2.5',
    ];
    $paddingClass = $paddings[$padding] ?? $paddings['md'];

    $colors = \Anzims\Satura\Support\Colors::map();
    $palette = $colors[$color] ?? $colors['accent'];

    $activeTone = \Anzims\Satura\Support\Colors::tabBorder($color)
        .' '
        .($textColor ? \Anzims\Satura\Support\Colors::tabText($color) : 'text-ui-fg');
    $inactiveTone = 'border-transparent text-ui-muted hover:text-ui-fg';

    // tone — имя палитры Colors: активная вкладка заливается soft-тоном,
    // неактивная получает ghost-текст того же цвета.
    if ($tone !== null && trim((string) $tone) !== '') {
        $toneName = (string) $tone;
        $tonePalette = $colors[$toneName] ?? null;

        if ($tonePalette !== null) {
            $activeTone = trim($tonePalette['soft'].' '.\Anzims\Satura\Support\Colors::tabBorder($toneName));
            $inactiveTone = trim('border-transparent '.$tonePalette['ghost']);
        }
    }

    if ($activeClass !== null && trim((string) $activeClass) !== '') {
        $activeTone = trim((string) $activeClass);
    }

    if ($inactiveClass !== null && trim((string) $inactiveClass) !== '') {
        $inactiveTone = trim((string) $inactiveClass);
    }

    $activeTone = str_replace("'", "\\'", $activeTone);
    $inactiveTone = str_replace("'", "\\'", $inactiveTone);

    // Свой клик (переключение вкладки + событие) склеиваем с переданным
    // x-on:click: в элементе может быть только один такой атрибут, второй
    // браузер проигнорировал бы. wire:click, disabled и прочие атрибуты
    // уходят в $attributes как есть — их обрабатывает вызывающий.
    $ownClick = "active = '".$key."'; \$dispatch('tab-changed', { name: ".json_encode((string) $name, JSON_UNESCAPED_UNICODE).' })';
    $extraClick = $attributes->get('x-on:click');
    $attributes = $attributes->except('x-on:click');
    $click = $extraClick !== null && trim($extraClick) !== '' ? $ownClick.'; '.$extraClick : $ownClick;
@endphp

<button
    type="button"
    role="tab"
    id="tab-{{ $name }}"
    :aria-selected="active === '{{ $key }}' ? 'true' : 'false'"
    :tabindex="active === '{{ $key }}' ? '0' : '-1'"
    x-on:click="{{ $click }}"
    {{ $attributes->class([
        '-mb-px cursor-pointer border-b-2 '.$paddingClass.' text-ui-sm font-medium transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ui-accent',
    ]) }}
    :class="active === '{{ $key }}'
        ? '{{ $activeTone }}'
        : '{{ $inactiveTone }}'"
>{{ $slot }}</button>
