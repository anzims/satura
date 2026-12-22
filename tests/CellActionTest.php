<?php

declare(strict_types=1);

it('wraps content with hover and focus actions in a slot', function (): void {
    $html = (string) $this->blade('<x-sat::cell-action>
        <a href="/42">Дело 42</a>
        <x-slot:actions>
            <x-sat::icon-button icon="copy" label="Скопировать" />
        </x-slot:actions>
    </x-sat::cell-action>');

    expect($html)->toContain('data-sat-cell-action');
    expect($html)->toContain('data-position="right"');
    expect($html)->toContain('data-sat-cell-actions');
    expect($html)->toContain('data-sat-cell-actions-inner');
    expect($html)->toContain('x-on:mouseenter="shown = true"');
    expect($html)->toContain('x-on:mouseleave="shown = false"');
    expect($html)->toContain('x-on:focusin="shown = true"');
    expect($html)->toContain('$event.currentTarget.contains($event.relatedTarget)');
    expect($html)->toContain('left: 100%');
    expect($html)->toContain('z-index: 20');
    expect($html)->toContain('visibility: hidden');
    expect($html)->toContain('pointer-events: none');
    expect($html)->toContain('Дело 42');
    expect($html)->toContain('aria-label="Скопировать"');
});

it('supports left and center positions with configurable z-index and offset', function (): void {
    $left = (string) $this->blade('<x-sat::cell-action position="left" :z="35" offset="0.5rem">Текст<x-slot:actions><button>Действие</button></x-slot:actions></x-sat::cell-action>');

    expect($left)->toContain('data-position="left"');
    expect($left)->toContain('right: 100%');
    expect($left)->toContain('padding-right: 0.5rem');
    expect($left)->toContain('z-index: 35');
    expect($left)->toContain('pointer-events: auto');

    $center = (string) $this->blade('<x-sat::cell-action position="center" offset="none">Текст<x-slot:actions><span>+</span></x-slot:actions></x-sat::cell-action>');

    expect($center)->toContain('data-position="center"');
    expect($center)->toContain('inset: 0');
    expect($center)->toContain('justify-content: center');
});

it('supports an items array with icon buttons, tooltips and click handlers', function (): void {
    $items = [
        [
            'icon' => 'copy',
            'label' => 'Скопировать ссылку',
            'placement' => 'bottom',
            'click' => 'copyUrl()',
            'attributes' => ['data-test' => 'copy'],
        ],
        [
            'icon' => 'plus',
            'text' => 'Добавить',
            'tooltip' => false,
            'variant' => 'outline',
            'color' => 'green',
            'size' => 'xs',
            'wireClick' => 'add(1)',
        ],
        ['label' => 'Открыть', 'href' => '/open'],
    ];

    $html = (string) $this->blade('<x-sat::cell-action :items="$items">Ячейка</x-sat::cell-action>', ['items' => $items]);

    expect($html)->toContain('data-sat-cell-action');
    expect($html)->toContain('aria-label="Скопировать ссылку"');
    expect($html)->toContain('satura-tooltip');
    expect($html)->toContain('x-on:click="copyUrl()"');
    expect($html)->toContain('data-test="copy"');
    expect($html)->toContain('Добавить');
    expect($html)->toContain('wire:click="add(1)"');
    expect($html)->toContain('border-green-300');
    expect($html)->toContain('href="/open"');
    expect($html)->toContain('aria-label="Открыть"');
});

it('can render visual-only pass-through actions with block layout', function (): void {
    $html = (string) $this->blade('<x-sat::cell-action position="center" :interactive="false" block>
        <x-slot:actions><span data-plus>+</span></x-slot:actions>
    </x-sat::cell-action>');

    expect($html)->toContain('data-position="center"');
    expect($html)->toContain('display: flex');
    expect($html)->toContain('width: 100%');
    expect($html)->toContain('min-height: 1.25rem');
    expect($html)->toContain('pointer-events: none');
    expect($html)->not->toContain('pointer-events: auto');
});
