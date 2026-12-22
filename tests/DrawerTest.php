<?php

declare(strict_types=1);

it('renders a drawer dialog anchored to the right', function (): void {
    $this->blade('<x-sat::drawer>
        <x-sat::drawer.trigger><button>Открыть</button></x-sat::drawer.trigger>
        <x-sat::drawer.content title="Фильтры">Тело</x-sat::drawer.content>
    </x-sat::drawer>')
        ->assertSee('<dialog', false)
        ->assertSee('x-on:click="open = true"', false)
        ->assertSee('showModal()', false)
        ->assertSee('--sat-drawer-width: 26rem', false)
        ->assertSee('--sat-drawer-end: 0', false)
        ->assertSee('w-[var(--sat-drawer-width)]', false)
        ->assertSee('data-sat-drawer-root', false)
        ->assertSee('data-sat-drawer-handle', false)
        ->assertSee('startResize($event)', false)
        ->assertSee('backdropClick($event)', false)
        ->assertSee('Фильтры', false);
});

it('supports left placement and exact widths', function (): void {
    $this->blade('<x-sat::drawer placement="left" width="420px"><x-sat::drawer.content title="Меню">Тело</x-sat::drawer.content></x-sat::drawer>')
        ->assertSee('--sat-drawer-start: 0', false)
        ->assertSee('--sat-drawer-width: 420px', false);
});

it('renders a footer', function (): void {
    $this->blade('<x-sat::drawer><x-sat::drawer.content title="Т"><x-slot:footer><button>ОК</button></x-slot:footer>Тело</x-sat::drawer.content></x-sat::drawer>')
        ->assertSee('ОК', false)
        ->assertSee('justify-end', false);
});

it('animates in from the anchored edge', function (): void {
    $this->blade('<x-sat::drawer><x-sat::drawer.content title="Т">Тело</x-sat::drawer.content></x-sat::drawer>')
        ->assertSee('data-sat-drawer', false)
        ->assertSee('--sat-drawer-from: 100%', false);

    $this->blade('<x-sat::drawer placement="left"><x-sat::drawer.content title="Т">Тело</x-sat::drawer.content></x-sat::drawer>')
        ->assertSee('--sat-drawer-from: -100%', false);
});

it('animates the panel out on close as well', function (): void {
    $css = file_get_contents(__DIR__.'/../resources/css/satura.css');

    expect($css)->toContain('[data-sat-drawer]:not([open])');
    expect($css)->toContain('allow-discrete');
});

it('controls the backdrop dimming', function (): void {
    $this->blade('<x-sat::drawer dim="sm"><x-sat::drawer.content title="Т">Тело</x-sat::drawer.content></x-sat::drawer>')
        ->assertSee('--sat-backdrop-alpha: 0.25', false);
});

it('makes every drawer resizable with a min width and keyboard support', function (): void {
    $html = (string) $this->blade('<x-sat::drawer width="420px" min-width="18rem">
        <x-sat::drawer.content title="Т">Тело</x-sat::drawer.content>
    </x-sat::drawer>');

    expect($html)->toContain('resizable: true');
    expect($html)->toContain('minWidth: 288');
    expect($html)->toContain('initialWidth: 420');
    expect($html)->toContain('startResize(event)');
    expect(html_entity_decode($html, ENT_QUOTES))->toContain("adjustWidth(placement === 'right' ? 16 : -16)");
    expect($html)->toContain('setPointerCapture');

    $fixed = (string) $this->blade('<x-sat::drawer :resizable="false">
        <x-sat::drawer.content title="Т">Тело</x-sat::drawer.content>
    </x-sat::drawer>');

    expect($fixed)->toContain('resizable: false');
    expect($fixed)->toContain('x-show="resizable"');
});

it('keeps parent drawers visible and propagates nested width in cascade', function (): void {
    $html = (string) $this->blade('<x-sat::drawer>
        <x-sat::drawer.content title="Родитель">
            <x-sat::drawer width="sm">
                <x-sat::drawer.content title="Ребёнок">Тело</x-sat::drawer.content>
            </x-sat::drawer>
        </x-sat::drawer.content>
    </x-sat::drawer>');

    expect($html)->toContain('strip: 32');
    expect($html)->toContain('rootElement()');
    expect($html)->toContain('parentDrawer()');
    expect($html)->toContain('expandForChild(childWidth)');
    expect($html)->toContain('syncParentWidth()');
    expect($html)->toContain('child + this.strip');
    expect($html)->toContain('x-on:click="backdropClick($event)"');
    expect($html)->toContain('let keepRoot = null;');
    expect($html)->toContain('keepRoot = ancestor.rootElement ? ancestor.rootElement() : (ancestor.$el || ancestor.rootEl);');
    expect($html)->toContain('const root = current.rootElement ? current.rootElement() : (current.$el || current.rootEl);');
    expect($html)->toContain('if (root === keepRoot) {');
});
