@props([
    'name' => null,
    'color' => 'accent',
    'textColor' => false,
])

@php
    $key = str_replace("'", "\\'", (string) $name);

    $activeTone = \Anzims\Satura\Support\Colors::tabBorder($color)
        .' '
        .($textColor ? \Anzims\Satura\Support\Colors::tabText($color) : 'text-ui-fg');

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
        '-mb-px cursor-pointer border-b-2 bg-transparent px-3 py-2 text-ui-sm font-medium transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ui-accent',
    ]) }}
    :class="active === '{{ $key }}'
        ? '{{ $activeTone }}'
        : 'border-transparent text-ui-muted hover:text-ui-fg'"
>{{ $slot }}</button>