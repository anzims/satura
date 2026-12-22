<?php

declare(strict_types=1);

it('renders a copy button with clipboard, fallback and copied state', function (): void {
    $html = (string) $this->blade('<x-sat::copy-button url="https://example.test/cases/42" />');

    expect($html)->toContain('data-copy-url="https://example.test/cases/42"');
    expect($html)->toContain('navigator.clipboard');
    expect($html)->toContain('navigator.clipboard.writeText');
    expect($html)->toContain("document.execCommand('copy')");
    expect($html)->toContain("el.closest('dialog[open]')");
    expect($html)->toContain('setSelectionRange');
    expect($html)->toContain('prev.focus()');
    expect($html)->toContain("new CustomEvent('copied'");
    expect($html)->toContain('detail: { url }');
    expect($html)->toContain('this.copied = false;');
    expect($html)->toContain('1500');
    expect($html)->toContain('aria-label="Скопировать ссылку"');
    expect($html)->toContain('x-bind:aria-label');
    expect($html)->toContain('Ссылка скопирована');
    expect($html)->toContain('data-copied="copied ? \'1\' : null"');
    expect($html)->toContain('satura-tooltip');
    expect($html)->toContain('Скопировать ссылку');
    expect($html)->toContain('size-3');
    expect($html)->toContain('text-green-600');
});

it('supports custom text, placement, size, icons and duration', function (): void {
    $html = (string) $this->blade(
        '<x-sat::copy-button url="/cases/7" text="Копировать" tooltip="Ссылка на дело" copied-text="Готово" placement="bottom" size="sm" variant="outline" color="blue" copied-color="yellow" icon="x-mark" copied-icon="plus" :duration="600" max-width="md" :bg-opacity="50" x-on:copied="track($event)" />'
    );

    expect($html)->toContain('data-copy-url="/cases/7"');
    expect($html)->toContain('Ссылка на дело');
    expect($html)->toContain('Готово');
    expect($html)->toContain('bottom');
    expect($html)->toContain('Копировать');
    expect($html)->toContain('600');
    expect($html)->toContain('x-on:copied="track($event)"');
    expect($html)->toContain('size-4');
    expect($html)->toContain('text-yellow-600');
    expect($html)->toContain('bg-neutral-900/50');
});

it('can render without a tooltip', function (): void {
    $html = (string) $this->blade('<x-sat::copy-button url="/x" :tooltip="false" />');

    expect($html)->not->toContain('satura-tooltip');
    expect($html)->toContain('data-copy-url="/x"');
});
