<?php

declare(strict_types=1);

it('renders triggers and panels with ARIA roles', function (): void {
    $this->blade('<x-sat::tabs default="one">
        <x-slot:triggers>
            <x-sat::tabs.trigger name="one">Первый</x-sat::tabs.trigger>
            <x-sat::tabs.trigger name="two">Второй</x-sat::tabs.trigger>
        </x-slot:triggers>

        <x-sat::tabs.panel name="one">Содержимое один</x-sat::tabs.panel>
        <x-sat::tabs.panel name="two">Содержимое два</x-sat::tabs.panel>
    </x-sat::tabs>')
        ->assertSee('role="tablist"', false)
        ->assertSee('role="tab"', false)
        ->assertSee('role="tabpanel"', false)
        ->assertSee('aria-labelledby="tab-one"', false)
        ->assertSee("active: 'one'", false)
        ->assertSee('x-cloak', false);
});

it('underlines the active trigger without colouring the text', function (): void {
    $this->blade('<x-sat::tabs default="one">
        <x-slot:triggers>
            <x-sat::tabs.trigger name="one" color="green">Первый</x-sat::tabs.trigger>
        </x-slot:triggers>
        <x-sat::tabs.panel name="one">Текст</x-sat::tabs.panel>
    </x-sat::tabs>')
        ->assertSee('border-green-600 dark:border-green-400 text-ui-fg', false)
        ->assertSee('border-transparent text-ui-muted', false);
});

it('colours the text only when asked', function (): void {
    $this->blade('<x-sat::tabs default="one">
        <x-slot:triggers>
            <x-sat::tabs.trigger name="one" color="red" text-color>Первый</x-sat::tabs.trigger>
        </x-slot:triggers>
        <x-sat::tabs.panel name="one">Текст</x-sat::tabs.panel>
    </x-sat::tabs>')
        ->assertSee('border-red-600 dark:border-red-400 text-red-700', false);
});

it('accepts a composed trigger', function (): void {
    $this->blade('<x-sat::tabs default="one">
        <x-slot:triggers>
            <x-sat::tabs.trigger name="one">Первый <span>3</span></x-sat::tabs.trigger>
        </x-slot:triggers>
        <x-sat::tabs.panel name="one">Текст</x-sat::tabs.panel>
    </x-sat::tabs>')
        ->assertSee('<span>3</span>', false);
});

it('passes attributes through to the trigger', function (): void {
    $html = (string) $this->blade('<x-sat::tabs default="one">
        <x-slot:triggers>
            <x-sat::tabs.trigger name="one" wire:click="setActiveTab(\'one\')" wire:loading.attr="disabled" disabled>Первый</x-sat::tabs.trigger>
        </x-slot:triggers>
        <x-sat::tabs.panel name="one">Текст</x-sat::tabs.panel>
    </x-sat::tabs>');

    expect($html)->toContain('wire:click="setActiveTab(\'one\')"');
    expect($html)->toContain('wire:loading.attr="disabled"');
    expect($html)->toContain('disabled="disabled"');
});

it('keeps its own click when a click handler is passed', function (): void {
    $html = (string) $this->blade('<x-sat::tabs default="one">
        <x-slot:triggers>
            <x-sat::tabs.trigger name="one" x-on:click="console.log(1)">Первый</x-sat::tabs.trigger>
        </x-slot:triggers>
        <x-sat::tabs.panel name="one">Текст</x-sat::tabs.panel>
    </x-sat::tabs>');

    $decoded = html_entity_decode($html, ENT_QUOTES);

    expect($decoded)->toContain('x-on:click="active = \'one\'; $dispatch(\'tab-changed\', { name: "one" }); console.log(1)"');
    expect(substr_count($decoded, 'x-on:click='))->toBe(1);
});

it('dispatches tab-changed when switched', function (): void {
    $html = (string) $this->blade('<x-sat::tabs default="one">
        <x-slot:triggers>
            <x-sat::tabs.trigger name="two">Второй</x-sat::tabs.trigger>
        </x-slot:triggers>
        <x-sat::tabs.panel name="two">Текст</x-sat::tabs.panel>
    </x-sat::tabs>');

    $decoded = html_entity_decode($html, ENT_QUOTES);

    expect($decoded)->toContain('$dispatch(\'tab-changed\', { name: "two" })');
});

it('syncs the active tab with the active prop controlled by the server', function (): void {
    $html = (string) $this->blade('<x-sat::tabs active="two">
        <x-slot:triggers>
            <x-sat::tabs.trigger name="one">Первый</x-sat::tabs.trigger>
            <x-sat::tabs.trigger name="two">Второй</x-sat::tabs.trigger>
        </x-slot:triggers>
        <x-sat::tabs.panel name="two">Текст</x-sat::tabs.panel>
    </x-sat::tabs>');

    expect($html)->toContain('data-active="two"');
    expect($html)->toContain("active: ''");
    expect($html)->not->toContain("active: 'two'");
    expect($html)->toContain("this.active = this.\$el.dataset.active ?? ''");
    expect($html)->toContain('MutationObserver');
    expect($html)->toContain("attributeFilter: ['data-active']");
    expect($html)->toContain('this.$el.dataset.active');

    $other = (string) $this->blade('<x-sat::tabs active="three">
        <x-slot:triggers>
            <x-sat::tabs.trigger name="three">Третий</x-sat::tabs.trigger>
        </x-slot:triggers>
        <x-sat::tabs.panel name="three">Текст</x-sat::tabs.panel>
    </x-sat::tabs>');

    preg_match('/x-data="([^"]+)"/', $html, $firstData);
    preg_match('/x-data="([^"]+)"/', $other, $secondData);

    expect($firstData[1])->toBe($secondData[1]);

    $uncontrolled = (string) $this->blade('<x-sat::tabs default="one">
        <x-slot:triggers><x-sat::tabs.trigger name="one">Первый</x-sat::tabs.trigger></x-slot:triggers>
        <x-sat::tabs.panel name="one">Текст</x-sat::tabs.panel>
    </x-sat::tabs>');

    expect($uncontrolled)->toContain("{ active: 'one' }");
    expect($uncontrolled)->not->toContain('data-active');
});

it('fills tab states with a tone palette', function (): void {
    $html = html_entity_decode((string) $this->blade('<x-sat::tabs default="one">
        <x-slot:triggers>
            <x-sat::tabs.trigger name="one" tone="green">Первый</x-sat::tabs.trigger>
        </x-slot:triggers>
        <x-sat::tabs.panel name="one">Текст</x-sat::tabs.panel>
    </x-sat::tabs>'), ENT_QUOTES);

    expect($html)->toContain('bg-green-100 text-green-800 hover:bg-green-200 dark:bg-green-950 dark:text-green-200 dark:hover:bg-green-900 border-green-600 dark:border-green-400');
    expect($html)->toContain("'border-transparent text-green-700 hover:bg-green-100 dark:text-green-300 dark:hover:bg-green-950'");
});

it('overrides active and inactive classes explicitly', function (): void {
    $html = html_entity_decode((string) $this->blade('<x-sat::tabs default="one">
        <x-slot:triggers>
            <x-sat::tabs.trigger name="one" tone="green" active-class="bg-sky-50 text-sky-700 border-sky-500" inactive-class="bg-white text-ui-muted">Первый</x-sat::tabs.trigger>
        </x-slot:triggers>
        <x-sat::tabs.panel name="one">Текст</x-sat::tabs.panel>
    </x-sat::tabs>'), ENT_QUOTES);

    expect($html)->toContain("? 'bg-sky-50 text-sky-700 border-sky-500'");
    expect($html)->toContain(": 'bg-white text-ui-muted'");
    expect($html)->not->toContain('bg-green-100');
});

it('renders default tablist gap and wrap classes', function (): void {
    $html = (string) $this->blade('<x-sat::tabs default="one">
        <x-slot:triggers><x-sat::tabs.trigger name="one">Первый</x-sat::tabs.trigger></x-slot:triggers>
        <x-sat::tabs.panel name="one">Текст</x-sat::tabs.panel>
    </x-sat::tabs>');

    expect($html)->toContain('class="flex flex-wrap items-center gap-1 border-b border-ui-border"');
});

it('supports gap presets and nowrap with horizontal scroll', function (): void {
    $cases = [
        'none' => 'gap-0',
        'xs' => 'gap-0.5',
        'sm' => 'gap-1',
        'md' => 'gap-2',
        'lg' => 'gap-3',
    ];

    foreach ($cases as $gap => $class) {
        $html = (string) $this->blade('<x-sat::tabs default="one" gap="'.$gap.'">
            <x-slot:triggers><x-sat::tabs.trigger name="one">Первый</x-sat::tabs.trigger></x-slot:triggers>
            <x-sat::tabs.panel name="one">Текст</x-sat::tabs.panel>
        </x-sat::tabs>');

        expect($html)->toContain('flex flex-wrap items-center '.$class.' border-b border-ui-border');
    }

    $unknown = (string) $this->blade('<x-sat::tabs default="one" gap="huge">
        <x-slot:triggers><x-sat::tabs.trigger name="one">Первый</x-sat::tabs.trigger></x-slot:triggers>
        <x-sat::tabs.panel name="one">Текст</x-sat::tabs.panel>
    </x-sat::tabs>');

    expect($unknown)->toContain('gap-1');

    $nowrap = (string) $this->blade('<x-sat::tabs default="one" :wrap="false" gap="xs">
        <x-slot:triggers><x-sat::tabs.trigger name="one">Первый</x-sat::tabs.trigger></x-slot:triggers>
        <x-sat::tabs.panel name="one">Текст</x-sat::tabs.panel>
    </x-sat::tabs>');

    expect($nowrap)->toContain('flex flex-nowrap overflow-x-auto overflow-y-hidden whitespace-nowrap items-center gap-0.5 border-b border-ui-border');
    expect($nowrap)->not->toContain('flex-wrap');

    $stringFalse = (string) $this->blade('<x-sat::tabs default="one" wrap="false">
        <x-slot:triggers><x-sat::tabs.trigger name="one">Первый</x-sat::tabs.trigger></x-slot:triggers>
        <x-sat::tabs.panel name="one">Текст</x-sat::tabs.panel>
    </x-sat::tabs>');

    expect($stringFalse)->toContain('flex-nowrap overflow-x-auto overflow-y-hidden whitespace-nowrap');
});

it('supports trigger padding presets with md as the current default', function (): void {
    $default = (string) $this->blade('<x-sat::tabs default="one">
        <x-slot:triggers><x-sat::tabs.trigger name="one">Первый</x-sat::tabs.trigger></x-slot:triggers>
        <x-sat::tabs.panel name="one">Текст</x-sat::tabs.panel>
    </x-sat::tabs>');

    expect($default)->toContain('border-b-2 px-3 py-2 text-ui-sm font-medium');

    $cases = [
        'xs' => 'px-1.5 py-1',
        'sm' => 'px-2 py-1.5',
        'md' => 'px-3 py-2',
        'lg' => 'px-4 py-2.5',
    ];

    foreach ($cases as $padding => $class) {
        $html = (string) $this->blade('<x-sat::tabs default="one">
            <x-slot:triggers><x-sat::tabs.trigger name="one" padding="'.$padding.'">Первый</x-sat::tabs.trigger></x-slot:triggers>
            <x-sat::tabs.panel name="one">Текст</x-sat::tabs.panel>
        </x-sat::tabs>');

        expect($html)->toContain('border-b-2 '.$class.' text-ui-sm font-medium');
        if ($padding !== 'md') {
            expect($html)->not->toContain(' border-b-2 px-3 py-2 ');
        }
    }

    $unknown = (string) $this->blade('<x-sat::tabs default="one">
        <x-slot:triggers><x-sat::tabs.trigger name="one" padding="huge">Первый</x-sat::tabs.trigger></x-slot:triggers>
        <x-sat::tabs.panel name="one">Текст</x-sat::tabs.panel>
    </x-sat::tabs>');

    expect($unknown)->toContain('border-b-2 px-3 py-2 text-ui-sm font-medium');
});
