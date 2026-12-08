<?php

declare(strict_types=1);

/*
 * Случайный id ломал поля в Livewire: после обновления компонента id (и `for`
 * у подписи) менялись, morph пересобирал узел, и поле теряло фокус.
 */

it('keeps the id stable across renders when wire:model is set', function (string $attribute): void {
    $template = '<x-sat::input '.$attribute.'="search" />';

    $first = (string) $this->blade($template);
    $second = (string) $this->blade($template);

    expect($first)->toContain('id="sat-input-search"');
    expect($second)->toContain('id="sat-input-search"');
})->with([
    'wire:model' => 'wire:model',
    'wire:model.live' => 'wire:model.live',
    'wire:model.live.debounce.300ms' => 'wire:model.live.debounce.300ms',
    'wire:model.blur' => 'wire:model.blur',
]);

it('keeps the id stable when only a name is set', function (): void {
    $first = (string) $this->blade('<x-sat::input name="email" />');
    $second = (string) $this->blade('<x-sat::input name="email" />');

    expect($first)->toContain('id="sat-input-email"');
    expect($second)->toContain('id="sat-input-email"');
});

it('derives the id from a dotted wire:model path', function (): void {
    $html = (string) $this->blade('<x-sat::input wire:model.live="form.search" />');

    expect($html)->toContain('id="sat-input-form-search"');
});

it('gives list items unique ids', function (): void {
    $html = (string) $this->blade('<x-sat::input name="items[0][title]" />');
    expect($html)->toContain('id="sat-input-items-0-title"');

    $html = (string) $this->blade('<x-sat::input name="items[1][title]" />');
    expect($html)->toContain('id="sat-input-items-1-title"');
});

it('prefers an explicit id', function (): void {
    $html = (string) $this->blade('<x-sat::input id="search" name="query" />');

    expect($html)->toContain('id="search"');
    expect($html)->not->toContain('sat-input-query');
});

it('keeps radio options of one group apart', function (): void {
    $first = (string) $this->blade('<x-sat::radio name="priority" label="Низкий" />');
    $second = (string) $this->blade('<x-sat::radio name="priority" label="Средний" />');

    preg_match('/id="([^"]+)"/', $first, $a);
    preg_match('/id="([^"]+)"/', $second, $b);

    expect($a[1])->not->toBe($b[1]);
});

it('keeps checkbox options with one name apart', function (): void {
    $first = (string) $this->blade('<x-sat::checkbox name="roles[]" label="Админ" />');
    $second = (string) $this->blade('<x-sat::checkbox name="roles[]" label="Оператор" />');

    preg_match('/id="([^"]+)"/', $first, $a);
    preg_match('/id="([^"]+)"/', $second, $b);

    expect($a[1])->not->toBe($b[1]);
});

it('stays deterministic for select, textarea and toggle as well', function (string $component): void {
    $template = '<x-sat::'.$component.' wire:model.live="status" />';

    expect((string) $this->blade($template))->toContain('id="sat-'.$component.'-status"')
        ->and((string) $this->blade($template))->toContain('id="sat-'.$component.'-status"');
})->with(['select', 'textarea', 'toggle']);

it('falls back to a random id when there is nothing to derive it from', function (): void {
    $first = (string) $this->blade('<x-sat::input />');
    $second = (string) $this->blade('<x-sat::input />');

    preg_match('/id="(sat-input-[A-Za-z0-9]{10})"/', $first, $a);
    preg_match('/id="(sat-input-[A-Za-z0-9]{10})"/', $second, $b);

    expect($a)->toHaveCount(2)->and($b)->toHaveCount(2);
    expect($a[1])->not->toBe($b[1]);
});
