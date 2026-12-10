<?php

declare(strict_types=1);

it('shows a labelled clear button only when asked', function (): void {
    $plain = (string) $this->blade('<x-sat::input name="q" />');
    expect($plain)->not->toContain('aria-label="Очистить"');

    $clearable = (string) $this->blade('<x-sat::input name="q" clearable />');
    expect($clearable)->toContain('aria-label="Очистить"')
        ->and($clearable)->toContain('type="button"')
        ->and($clearable)->toContain('x-ref="field"')
        ->and($clearable)->toContain('pr-10');
});

it('hides the clear button when the field cannot be edited', function (): void {
    expect((string) $this->blade('<x-sat::input name="q" clearable disabled />'))
        ->not->toContain('aria-label="Очистить"');

    expect((string) $this->blade('<x-sat::input name="q" clearable readonly />'))
        ->not->toContain('aria-label="Очистить"');
});

it('wakes wire:model with native events after clearing', function (): void {
    $html = (string) $this->blade('<x-sat::input name="q" wire:model.live.debounce.300ms="search" clearable />');

    expect($html)->toContain("el.dispatchEvent(new Event('input', { bubbles: true }))")
        ->and($html)->toContain("el.dispatchEvent(new Event('change', { bubbles: true }))")
        ->and($html)->toContain('el.focus()');
});

it('clears on a double escape only', function (): void {
    $html = (string) $this->blade('<x-sat::input name="q" clearable />');

    expect($html)->toContain('now - this.armedAt < 700')
        ->and($html)->toContain('x-on:keydown.escape');
});

it('leaves escape inside an open dialog to the dialog', function (): void {
    $html = (string) $this->blade('<x-sat::input name="q" clearable />');

    expect($html)->toContain("this.\$refs.field.closest('dialog[open]')");
});
