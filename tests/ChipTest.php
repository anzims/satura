<?php

declare(strict_types=1);

it('renders a toggleable chip with selected state and aria-pressed', function (): void {
    $off = (string) $this->blade('<x-sat::chip :selected="false">Фильтр</x-sat::chip>');

    expect($off)->toContain('<button');
    expect($off)->toContain('type="button"');
    expect($off)->toContain('rounded-full');
    expect($off)->toContain('aria-pressed="false"');
    expect($off)->toContain('border-ui-border bg-ui-surface text-ui-fg');
    expect($off)->toContain('>Фильтр</button>');

    $on = (string) $this->blade('<x-sat::chip :selected="true">Фильтр</x-sat::chip>');

    expect($on)->toContain('aria-pressed="true"');
    expect($on)->toContain('border-transparent bg-ui-accent text-ui-accent-fg');
});

it('renders a static chip without aria-pressed when selected is omitted', function (): void {
    $html = (string) $this->blade('<x-sat::chip>Метка</x-sat::chip>');

    expect($html)->not->toContain('aria-pressed');
    expect($html)->toContain('bg-ui-surface');
});

it('applies colour and size to a chip', function (): void {
    $html = (string) $this->blade('<x-sat::chip :selected="true" color="green" size="sm">Активно</x-sat::chip>');

    expect($html)->toContain('bg-green-600 text-white');
    expect($html)->toContain('px-2.5 py-1 text-ui-xs');
    expect($html)->toContain('text-white hover:bg-green-700');

    $large = (string) $this->blade('<x-sat::chip :selected="false" size="lg">Большой</x-sat::chip>');
    expect($large)->toContain('px-3.5 py-1.5 text-ui-sm');

    $fallback = (string) $this->blade('<x-sat::chip :selected="true" color="unknown">Цвет</x-sat::chip>');
    expect($fallback)->toContain('bg-ui-accent text-ui-accent-fg');
});

it('passes attributes through to a plain chip', function (): void {
    $html = (string) $this->blade('<x-sat::chip :selected="true" wire:click="toggle(\'status\')" x-on:click.stop="log()" class="mt-2" disabled>Фильтр</x-sat::chip>');

    expect($html)->toContain('wire:click="toggle(\'status\')"');
    expect($html)->toContain('x-on:click.stop="log()"');
    expect($html)->toContain('mt-2');
    expect($html)->toContain('disabled="disabled"');
});

it('renders a removable chip with a cross button that emits chip-remove', function (): void {
    $html = (string) $this->blade('<x-sat::chip :selected="true" removable>Фильтр</x-sat::chip>');

    expect($html)->toContain('<span');
    expect(substr_count($html, '<button'))->toBe(2);
    expect($html)->toContain('aria-label="Удалить"');
    expect(str_contains($html, '<svg'))->toBeTrue();
    expect(html_entity_decode($html, ENT_QUOTES))->toContain("\$dispatch('chip-remove')");
    expect($html)->toContain('bg-ui-accent text-ui-accent-fg');
    expect($html)->toContain('>Фильтр</button>');
});

it('puts click handlers and classes in the right places on a removable chip', function (): void {
    $html = (string) $this->blade('<x-sat::chip selected removable wire:click="pick(\'x\')" class="mt-2">Фильтр</x-sat::chip>');

    expect($html)->toContain('<span class="');
    expect($html)->toContain('mt-2');
    expect($html)->toContain('wire:click="pick(\'x\')"');
});

it('supports custom remove attributes on a removable chip', function (): void {
    $html = (string) $this->blade('<x-sat::chip removable :remove-attributes="[\'wire:click\' => \'removeFilter(1)\', \'aria-label\' => \'Убрать фильтр\', \'class\' => \'ms-1\']">Фильтр</x-sat::chip>');

    expect(html_entity_decode($html, ENT_QUOTES))->toContain('wire:click="removeFilter(1)"');
    expect($html)->toContain('aria-label="Убрать фильтр"');
    expect($html)->toContain('ms-1');
    expect(html_entity_decode($html, ENT_QUOTES))->toContain("\$dispatch('chip-remove')");

    $custom = (string) $this->blade('<x-sat::chip removable :remove-attributes="[\'x-on:click\' => \'removeNow()\']">Фильтр</x-sat::chip>');

    expect(html_entity_decode($custom, ENT_QUOTES))->toContain('x-on:click="removeNow()"');
    expect(html_entity_decode($custom, ENT_QUOTES))->not->toContain('chip-remove');
});
