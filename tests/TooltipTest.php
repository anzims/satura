<?php

declare(strict_types=1);

it('renders a tooltip around the slot', function (): void {
    $this->blade('<x-sat::tooltip text="Подсказка"><button>Кнопка</button></x-sat::tooltip>')
        ->assertSee('role="tooltip"', false)
        ->assertSee('x-teleport="body"', false)
        ->assertSee('Подсказка', false)
        ->assertSee('<button>Кнопка</button>', false);
});

it('survives Livewire morphing', function (): void {
    // id плашки случайный на каждом рендере, а морф Livewire сравнивает узлы
    // по id. Стабильный wire:key удерживает правку на месте, иначе плашка
    // заменяется клоном без Alpine-скоупа и висит видимой в углу экрана.
    // aria-describedby после морфа берётся из актуального id в DOM.
    $this->blade('<x-sat::tooltip text="Подсказка">Т</x-sat::tooltip>')
        ->assertSee('wire:key="satura-tooltip"', false)
        ->assertSee('this.$refs.tip ? this.$refs.tip.id : this.tipId', false);
});

it('places the bubble on the requested side', function (): void {
    $this->blade('<x-sat::tooltip text="Слева" placement="left">Т</x-sat::tooltip>')
        ->assertSee("side: 'left'", false)
        ->assertSee("align: 'center'", false);

    $this->blade('<x-sat::tooltip text="Снизу" placement="bottom-start">Т</x-sat::tooltip>')
        ->assertSee("side: 'bottom'", false)
        ->assertSee("align: 'start'", false);
});

it('meets the corner of the trigger diagonally', function (): void {
    $this->blade('<x-sat::tooltip text="A" placement="top-left">Т</x-sat::tooltip>')
        ->assertSee("align: 'corner'", false)
        ->assertSee("corner: 'left'", false)
        ->assertSee('trigger.left - w', false);

    $this->blade('<x-sat::tooltip text="B" placement="bottom-right">Т</x-sat::tooltip>')
        ->assertSee("corner: 'right'", false)
        ->assertSee('trigger.right', false);
});

it('accepts the corner written with a space', function (): void {
    $this->blade('<x-sat::tooltip text="A" placement="bottom right">Т</x-sat::tooltip>')
        ->assertSee("align: 'corner'", false)
        ->assertSee("corner: 'right'", false);

    $this->blade('<x-sat::tooltip text="B" placement="right top">Т</x-sat::tooltip>')
        ->assertSee("side: 'right'", false)
        ->assertSee("align: 'corner'", false)
        ->assertSee("corner: 'top'", false);
});

it('meets the corner of a side placement diagonally', function (): void {
    $html = (string) $this->blade('<x-sat::tooltip text="A" placement="right bottom">Т</x-sat::tooltip>');

    expect($html)->toContain("corner === 'top' ? trigger.top - h : trigger.bottom");
});

it('ignores contradictory or unknown placements', function (): void {
    $this->blade('<x-sat::tooltip text="A" placement="right left">Т</x-sat::tooltip>')
        ->assertSee("side: 'right'", false)
        ->assertSee("align: 'center'", false)
        ->assertDontSee("corner: 'left'", false);

    $this->blade('<x-sat::tooltip text="B" placement="top bottom">Т</x-sat::tooltip>')
        ->assertSee("side: 'top'", false)
        ->assertSee("align: 'center'", false);

    $this->blade('<x-sat::tooltip text="C" placement="banana">Т</x-sat::tooltip>')
        ->assertSee("side: 'top'", false)
        ->assertSee("align: 'center'", false);
});

it('keeps the bubble inside the viewport', function (): void {
    $html = (string) $this->blade('<x-sat::tooltip text="A">Т</x-sat::tooltip>');

    expect($html)->toContain('Math.min(Math.max(margin, top), window.innerHeight - h - margin)');
    expect($html)->toContain('Math.min(Math.max(margin, left), window.innerWidth - w - margin)');
});

it('measures the bubble while it still has a layout box', function (): void {
    $html = (string) $this->blade('<x-sat::tooltip text="A">Т</x-sat::tooltip>');

    expect($html)->toContain('this.$refs.tip.offsetWidth');
    expect($html)->toContain('this.$refs.tip.offsetHeight');
    expect($html)->not->toContain('x-show="open"');
    expect($html)->toContain("(shown ? 'visible' : 'hidden')");
});

it('flips to the opposite side when the preferred one does not fit', function (): void {
    $html = (string) $this->blade('<x-sat::tooltip text="A" placement="top">Т</x-sat::tooltip>');

    expect($html)->toContain("const opposite = { top: 'bottom', bottom: 'top', left: 'right', right: 'left' }");
    expect($html)->toContain('this.effSide = side');
});

it('waits before showing', function (): void {
    $html = (string) $this->blade('<x-sat::tooltip text="A" :delay="250">Т</x-sat::tooltip>');

    expect($html)->toContain('}, 250)');
    expect($html)->toContain('clearTimeout(this.timer)');
});

it('draws the arrow as a triangle so a translucent background does not double up', function (): void {
    $html = (string) $this->blade('<x-sat::tooltip text="A" arrow :bg-opacity="75">Т</x-sat::tooltip>');

    // Отвесная стрелка 10×6, боковая — 6×10: иначе она выходит вытянутой.
    expect($html)->toContain("effSide === 'top' || effSide === 'bottom' ? 10 : 6");
    expect($html)->toContain("effSide === 'top' || effSide === 'bottom' ? 6 : 10");
    expect($html)->not->toContain('rotate-45');
    expect(substr_count($html, 'bg-neutral-900/75'))->toBe(2);
});

it('can draw an arrow', function (): void {
    $html = (string) $this->blade('<x-sat::tooltip text="A" arrow placement="bottom">Т</x-sat::tooltip>');

    expect($html)->toContain('clip-path');
    expect($html)->toContain('polygon(50% 0, 100% 100%, 0 100%)');
    expect($html)->toContain("'bottom-full -translate-x-1/2'");
    expect($html)->toContain("'left: ' + arrowX + 'px'");
});

it('keeps the arrow pointing at the trigger when the bubble is clamped', function (): void {
    $html = (string) $this->blade('<x-sat::tooltip text="A" arrow>Т</x-sat::tooltip>');

    expect($html)->toContain('trigger.left + trigger.width / 2 - this.left');
    expect($html)->toContain('Math.max(margin, w - margin)');
});

it('hides when the page scrolls', function (): void {
    $html = (string) $this->blade('<x-sat::tooltip text="A">Т</x-sat::tooltip>');

    expect($html)->toContain('x-on:scroll.window.capture="hide(true)"');
});

it('hides when the pointer leaves the window', function (): void {
    $html = (string) $this->blade('<x-sat::tooltip text="A">Т</x-sat::tooltip>');

    expect($html)->toContain('x-on:mouseout.window');
    expect($html)->toContain('$event.relatedTarget || hide(true)');
});

it('waits a moment before hiding', function (): void {
    $html = (string) $this->blade('<x-sat::tooltip text="A">Т</x-sat::tooltip>');

    expect($html)->toContain('hideDelay: 100');
    expect($html)->toContain('this.hideTimer = setTimeout');

    expect((string) $this->blade('<x-sat::tooltip text="A" :hide-delay="0">Т</x-sat::tooltip>'))->toContain('hideDelay: 0');
});

it('hides immediately on escape and scroll', function (): void {
    $html = (string) $this->blade('<x-sat::tooltip text="A">Т</x-sat::tooltip>');

    expect($html)->toContain('x-on:keydown.escape.window="hide(true)"');
});

it('fades in and out unless the user asked for less motion', function (): void {
    $html = (string) $this->blade('<x-sat::tooltip text="A">Т</x-sat::tooltip>');

    expect($html)->toContain('prefers-reduced-motion: reduce');
    expect($html)->toContain('transition: opacity ');
    expect($html)->toContain('visibility 0s linear ');
});

it('can auto hide after a timeout', function (): void {
    $html = (string) $this->blade('<x-sat::tooltip text="A" :auto-hide="1500">Т</x-sat::tooltip>');

    expect($html)->toContain('autoHide: 1500');
    expect($html)->toContain('setTimeout(() => this.hide(), this.autoHide)');
});

it('repositions when the window is resized', function (): void {
    $html = (string) $this->blade('<x-sat::tooltip text="A">Т</x-sat::tooltip>');

    expect($html)->toContain('x-on:resize.window="open && position()"');
});

it('can remove the gap so corners touch', function (): void {
    $html = (string) $this->blade('<x-sat::tooltip text="A" offset="none">Т</x-sat::tooltip>');

    expect($html)->toContain('gap: 0');
});

it('never grows wider than the viewport', function (): void {
    $html = (string) $this->blade('<x-sat::tooltip text="A">Т</x-sat::tooltip>');
    expect($html)->toContain('max-width: min(20rem, calc(100vw - 1rem))');

    $html = (string) $this->blade('<x-sat::tooltip text="A" max-width="sm">Т</x-sat::tooltip>');
    expect($html)->toContain('max-width: min(24rem, calc(100vw - 1rem))');

    $html = (string) $this->blade('<x-sat::tooltip text="A" max-width="none">Т</x-sat::tooltip>');
    expect($html)->toContain('max-width: calc(100vw - 1rem)');
});

it('lets the pointer move onto the bubble without it disappearing', function (): void {
    $html = (string) $this->blade('<x-sat::tooltip text="A">Т</x-sat::tooltip>');

    expect($html)->toContain('pointer-events-auto');
    expect($html)->toContain('x-on:mouseenter="cancelHide()"');
    expect($html)->toContain('cancelHide()');
    expect($html)->toContain('clearTimeout(this.hideTimer)');
});

it('describes the trigger for screen readers', function (): void {
    $html = (string) $this->blade('<x-sat::tooltip text="Сохранить"><button>OK</button></x-sat::tooltip>');

    expect($html)->toContain('role="tooltip"');
    expect($html)->toContain('aria-describedby');
    expect($html)->toMatch('/id="satura-tooltip-[0-9a-f]{8}"/');
});

it('hides the arrow when the bubble is clamped onto the trigger', function (): void {
    $html = (string) $this->blade('<x-sat::tooltip text="A" arrow>Т</x-sat::tooltip>');

    expect($html)->toContain('this.arrowVisible = overlap <= 0');
    expect($html)->toContain('x-show="arrowVisible"');
});

it('moves to a perpendicular side when nothing fits beside the trigger', function (): void {
    $html = (string) $this->blade('<x-sat::tooltip text="A" placement="right">Т</x-sat::tooltip>');

    expect($html)->toContain('const sideways =');
    expect($html)->toContain('sideways[side].find(fits) ?? side');
    expect($html)->toContain('along.includes(corner)');
});

it('can make only the background translucent', function (): void {
    $html = (string) $this->blade('<x-sat::tooltip text="A">Т</x-sat::tooltip>');
    expect($html)->toContain('bg-neutral-900 dark:bg-neutral-100');
    expect($html)->not->toContain('text-white/');

    $html = (string) $this->blade('<x-sat::tooltip text="A" arrow :bg-opacity="90">Т</x-sat::tooltip>');
    expect(substr_count($html, 'bg-neutral-900/90 dark:bg-neutral-100/90'))->toBe(2);

    // Округляем до ближайшей ступени из набора.
    expect((string) $this->blade('<x-sat::tooltip text="A" :bg-opacity="62">Т</x-sat::tooltip>'))
        ->toContain('bg-neutral-900/50 dark:bg-neutral-100/50');

    expect((string) $this->blade('<x-sat::tooltip text="A" :bg-opacity="25">Т</x-sat::tooltip>'))
        ->toContain('bg-neutral-900/25 dark:bg-neutral-100/25');
});

it('renders the bubble in the top layer through the Popover API', function (): void {
    $html = (string) $this->blade('<x-sat::tooltip text="A">Т</x-sat::tooltip>');

    expect($html)->toContain('popover="manual"');
    expect($html)->toContain('showPopover()');
    expect($html)->toContain('hidePopover()');
    expect($html)->toContain(':popover-open');
    expect($html)->toContain('overflow: visible');
    expect($html)->toContain('margin: 0; border: 0');
    expect($html)->toContain('this.showTip();');
});

it('hides the bubble when its dialog closes', function (): void {
    $html = (string) $this->blade('<x-sat::tooltip text="A">Т</x-sat::tooltip>');

    expect($html)->toContain("this.\$refs.trigger.closest('dialog')");
    expect($html)->toContain("this.dialog.addEventListener('close', this.dialogClose)");
    expect($html)->toContain("this.dialog.removeEventListener('close', this.dialogClose)");
    expect($html)->toContain('this.dialogClose = () => this.hide(true)');
    expect($html)->toContain('this.hideTipNow()');
});
