@props([
    'text' => null,
    'placement' => 'top',
    'offset' => 'sm',
    'delay' => 120,
    'hideDelay' => 100,
    'autoHide' => 0,
    'arrow' => false,
    'maxWidth' => 'xs',
    'bgOpacity' => 100,
])

@php
    // "bottom right", "bottom-right" и "bottom_right" — одно и то же.
    $tokens = preg_split('/[\s_-]+/', mb_strtolower(trim((string) $placement)), -1, PREG_SPLIT_NO_EMPTY) ?: [];

    $side = $tokens[0] ?? '';
    $known = in_array($side, ['top', 'bottom', 'left', 'right'], true);
    $second = $known ? ($tokens[1] ?? '') : '';

    // Неизвестная сторона — не ломаем разметку, а показываем подсказку сверху.
    if (! $known) {
        $side = 'top';
        $second = '';
    }

    $align = 'center';
    $corner = null;

    // Второй токен — перпендикулярная сторона: пузырь цепляется за угол
    // триггера по диагонали. Совпадающие и параллельные оси («right left»,
    // «top bottom», «left left») отбрасываем — остаётся обычное положение.
    if (in_array($second, ['top', 'bottom', 'left', 'right'], true) && $second !== $side) {
        $perpendicular = in_array($side, ['top', 'bottom'], true)
            ? in_array($second, ['left', 'right'], true)
            : in_array($second, ['top', 'bottom'], true);

        if ($perpendicular) {
            $corner = $second;
            $align = 'corner';
        }
    } elseif (in_array($second, ['start', 'center', 'end'], true)) {
        $align = $second;
    }

    $gap = $offset === 'none' ? 0 : 6;
    $delay = max(0, (int) $delay);
    $hideDelay = max(0, (int) $hideDelay);
    $autoHide = max(0, (int) $autoHide);

    $caps = [
        'none' => null,
        'xs' => '20rem',
        'sm' => '24rem',
        'md' => '28rem',
    ];

    $cap = array_key_exists($maxWidth, $caps) ? $caps[$maxWidth] : $caps['xs'];

    // Ширина никогда не больше вьюпорта: иначе на узком экране пузырь ложится
    // поверх триггера и стрелка смотрит в него.
    $widthStyle = $cap === null
        ? 'max-width: calc(100vw - 1rem);'
        : 'max-width: min('.$cap.', calc(100vw - 1rem));';

    // Прозрачность только у фона: текст и стрелка остаются непрозрачными.
    $alphas = [
        100 => 'bg-neutral-900 dark:bg-neutral-100',
        95 => 'bg-neutral-900/95 dark:bg-neutral-100/95',
        90 => 'bg-neutral-900/90 dark:bg-neutral-100/90',
        80 => 'bg-neutral-900/80 dark:bg-neutral-100/80',
        75 => 'bg-neutral-900/75 dark:bg-neutral-100/75',
        50 => 'bg-neutral-900/50 dark:bg-neutral-100/50',
        25 => 'bg-neutral-900/25 dark:bg-neutral-100/25',
    ];

    $requested = max(0, min(100, (int) $bgOpacity));
    $step = array_key_first($alphas);

    foreach (array_keys($alphas) as $candidate) {
        if (abs($candidate - $requested) < abs($step - $requested)) {
            $step = $candidate;
        }
    }

    $bgClass = $alphas[$step];

    $tipId = 'satura-tooltip-'.substr(md5(uniqid('', true)), 0, 8);
@endphp

<span
    x-data="{
        open: false,
        shown: false,
        timer: null,
        hideTimer: null,
        autoTimer: null,
        popoverTimer: null,
        dialog: null,
        dialogClose: null,
        fade: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 0 : 150,
        top: 0,
        left: 0,
        arrowX: 0,
        arrowY: 0,
        arrowVisible: true,
        tipId: '{{ $tipId }}',
        side: '{{ $side }}',
        effSide: '{{ $side }}',
        align: '{{ $align }}',
        corner: '{{ $corner ?? '' }}',
        gap: {{ $gap }},
        hideDelay: {{ $hideDelay }},
        autoHide: {{ $autoHide }},
        init() {
            this.describe();
            this.dialog = this.$refs.trigger ? this.$refs.trigger.closest('dialog') : null;
            if (this.dialog) {
                this.dialogClose = () => this.hide(true);
                this.dialog.addEventListener('close', this.dialogClose);
            }
        },
        destroy() {
            clearTimeout(this.timer);
            clearTimeout(this.hideTimer);
            clearTimeout(this.autoTimer);
            clearTimeout(this.popoverTimer);
            if (this.dialog && this.dialogClose) {
                this.dialog.removeEventListener('close', this.dialogClose);
            }
            this.hideTipNow();
        },
        showTip() {
            const tip = this.$refs.tip;
            if (! tip) {
                return;
            }

            clearTimeout(this.popoverTimer);
            this.popoverTimer = null;
            if (typeof tip.showPopover === 'function' && ! tip.matches(':popover-open')) {
                tip.showPopover();
            }
        },
        hideTipNow() {
            const tip = this.$refs.tip;
            if (tip && typeof tip.hidePopover === 'function' && tip.matches(':popover-open')) {
                tip.hidePopover();
            }
        },
        hideTip(immediate = false) {
            clearTimeout(this.popoverTimer);
            this.popoverTimer = null;
            if (immediate || this.fade === 0) {
                this.hideTipNow();

                return;
            }
            this.popoverTimer = setTimeout(() => this.hideTipNow(), this.fade);
        },
        describe() {
            // Подсказка — описание триггера для скринридеров. id плашки
            // генерируется заново при каждом рендере, поэтому на морфе
            // Livewire берём актуальный id из DOM, а не сохранённый.
            if (! this.$refs.trigger) {
                return;
            }

            const target = this.$refs.trigger.querySelector('a, button, input, select, textarea, [tabindex]') || this.$refs.trigger;
            target.setAttribute('aria-describedby', this.$refs.tip ? this.$refs.tip.id : this.tipId);
        },
        show() {
            clearTimeout(this.timer);
            clearTimeout(this.hideTimer);
            this.describe();
            this.timer = setTimeout(() => {
                this.open = true;
                this.$nextTick(() => {
                    this.position();
                    this.shown = true;
                    if (this.autoHide > 0) {
                        this.autoTimer = setTimeout(() => this.hide(), this.autoHide);
                    }
                });
            }, {{ $delay }});
        },
        cancelHide() {
            clearTimeout(this.hideTimer);
        },
        hide(immediate = false) {
            clearTimeout(this.timer);
            clearTimeout(this.hideTimer);
            clearTimeout(this.autoTimer);

            if (immediate || this.hideDelay === 0) {
                this.open = false;
                this.shown = false;
                this.hideTip(immediate);

                return;
            }

            this.hideTimer = setTimeout(() => {
                this.open = false;
                this.shown = false;
                this.hideTip();
            }, this.hideDelay);
        },
        fits(side, trigger, w, h, margin) {
            return {
                top: trigger.top - h - this.gap >= margin,
                bottom: trigger.bottom + h + this.gap <= window.innerHeight - margin,
                left: trigger.left - w - this.gap >= margin,
                right: trigger.right + w + this.gap <= window.innerWidth - margin,
            }[side];
        },
        position() {
            this.showTip();
            const trigger = this.$refs.trigger.getBoundingClientRect();
            const w = this.$refs.tip.offsetWidth;
            const h = this.$refs.tip.offsetHeight;
            const margin = 8;

            const opposite = { top: 'bottom', bottom: 'top', left: 'right', right: 'left' };
            const sideways = { top: ['left', 'right'], bottom: ['left', 'right'], left: ['top', 'bottom'], right: ['top', 'bottom'] };
            let side = this.side;
            let align = this.align;
            let corner = this.corner;

            const fits = (candidate) => this.fits(candidate, trigger, w, h, margin);

            if (! fits(side)) {
                if (fits(opposite[side])) {
                    side = opposite[side];
                } else {
                    // Ни сбоку, ни напротив не влезает — уходим на перпендикулярную сторону.
                    side = sideways[side].find(fits) ?? side;
                }
            }

            // Угол живёт только на перпендикулярной стороне; после разворота
            // диагональ теряет смысл и выравнивание возвращается к центру.
            const along = side === 'top' || side === 'bottom' ? ['left', 'right'] : ['top', 'bottom'];

            if (align === 'corner' && ! along.includes(corner)) {
                align = 'center';
                corner = null;
            }

            this.effSide = side;

            let top = 0;
            let left = 0;

            if (side === 'top' || side === 'bottom') {
                top = side === 'top' ? trigger.top - h - this.gap : trigger.bottom + this.gap;

                if (align === 'corner') {
                    left = corner === 'left' ? trigger.left - w : trigger.right;
                } else if (align === 'start') { left = trigger.left; }
                else if (align === 'end') { left = trigger.right - w; }
                else { left = trigger.left + trigger.width / 2 - w / 2; }
            } else {
                left = side === 'left' ? trigger.left - w - this.gap : trigger.right + this.gap;

                if (align === 'corner') {
                    top = corner === 'top' ? trigger.top - h : trigger.bottom;
                } else if (align === 'start') { top = trigger.top; }
                else if (align === 'end') { top = trigger.bottom - h; }
                else { top = trigger.top + trigger.height / 2 - h / 2; }
            }

            this.top = Math.min(Math.max(margin, top), window.innerHeight - h - margin);
            this.left = Math.min(Math.max(margin, left), window.innerWidth - w - margin);

            const vertical = side === 'top' || side === 'bottom';

            // Если прижатие положило пузырь на триггер, стрелке некуда смотреть.
            const overlap = vertical
                ? Math.min(this.top + h, trigger.bottom) - Math.max(this.top, trigger.top)
                : Math.min(this.left + w, trigger.right) - Math.max(this.left, trigger.left);

            this.arrowVisible = overlap <= 0;

            if (vertical) {
                const center = trigger.left + trigger.width / 2 - this.left;
                this.arrowX = Math.min(Math.max(margin, center), Math.max(margin, w - margin));
            } else {
                const center = trigger.top + trigger.height / 2 - this.top;
                this.arrowY = Math.min(Math.max(margin, center), Math.max(margin, h - margin));
            }
        },
    }"
    x-on:mouseenter="show()"
    x-on:mouseleave="hide()"
    x-on:focusin="show()"
    x-on:focusout="hide()"
    x-on:keydown.escape.window="hide(true)"
    x-on:scroll.window.capture="hide(true)"
    x-on:resize.window="open && position()"
    x-on:mouseout.window="$event.relatedTarget || hide(true)"
    {{ $attributes->class(['inline-flex']) }}
>
    <span x-ref="trigger" class="inline-flex">{{ $slot }}</span>

    <template x-teleport="body">
        <span
            x-ref="tip"
            {{-- id меняется при каждом рендере, а Livewire на морфе сравнивает
                 узлы по id. Стабильный wire:key держит правку узла на месте:
                 без него плашка заменяется клоном без Alpine-скоупа и висит
                 видимой в левом верхнем углу. --}}
            wire:key="satura-tooltip"
            x-cloak
            id="{{ $tipId }}"
            role="tooltip"
            popover="manual"
            x-on:mouseenter="cancelHide()"
            x-on:mouseleave="hide()"
            :style="'{{ $widthStyle }} margin: 0; border: 0; overflow: visible; right: auto; bottom: auto; top: ' + top + 'px; left: ' + left + 'px; visibility: ' + (shown ? 'visible' : 'hidden') + '; opacity: ' + (shown ? 1 : 0) + '; transition: opacity ' + fade + 'ms ease, visibility 0s linear ' + (shown ? 0 : fade) + 'ms'"
            class="pointer-events-auto fixed z-50 rounded-ui-sm {{ $bgClass }} px-2 py-1 text-ui-2xs text-white shadow-lg dark:text-neutral-900"
        >
            {{ $text ?? '' }}

            @if ($arrow)
                <span
                    class="absolute {{ $bgClass }}"
                    x-show="arrowVisible"
                    :class="{
                        'top-full -translate-x-1/2': effSide === 'top',
                        'bottom-full -translate-x-1/2': effSide === 'bottom',
                        'left-full -translate-y-1/2': effSide === 'left',
                        'right-full -translate-y-1/2': effSide === 'right',
                    }"
                    :style="'width: ' + (effSide === 'top' || effSide === 'bottom' ? 10 : 6) + 'px; height: ' + (effSide === 'top' || effSide === 'bottom' ? 6 : 10) + 'px; clip-path: ' + (effSide === 'top' ? 'polygon(0 0, 100% 0, 50% 100%)' : effSide === 'bottom' ? 'polygon(50% 0, 100% 100%, 0 100%)' : effSide === 'left' ? 'polygon(0 0, 0 100%, 100% 50%)' : 'polygon(100% 0, 100% 100%, 0 50%)') + '; ' + (effSide === 'top' || effSide === 'bottom' ? 'left: ' + arrowX + 'px' : 'top: ' + arrowY + 'px')"
                    aria-hidden="true"
                ></span>
            @endif
        </span>
    </template>
</span>
