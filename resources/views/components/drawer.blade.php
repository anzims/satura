@props([
    'placement' => 'right',
    'width' => 'md',
    'dim' => 'md',
    'resizable' => true,
    'minWidth' => '16rem',
])

@php
    $widths = [
        'sm' => '20rem',
        'md' => '26rem',
        'lg' => '32rem',
        'xl' => '40rem',
    ];

    $drawerWidth = $widths[$width] ?? (is_string($width) && $width !== '' ? $width : $widths['md']);

    $start = $placement === 'left' ? '0' : 'auto';
    $end = $placement === 'right' ? '0' : 'auto';
    $from = $placement === 'left' ? '-100%' : '100%';

    $dims = ['none' => '0', 'sm' => '0.25', 'md' => '0.5', 'lg' => '0.75'];
    $alpha = $dims[$dim] ?? $dims['md'];

    $resizable = filter_var($resizable, FILTER_VALIDATE_BOOLEAN);

    // Пропсы ширины принимают CSS-длины; для расчётов в JS переводим их в px.
    $toPx = static function ($value, int $fallback): int {
        if (is_int($value) || is_float($value)) {
            return max(0, (int) round($value));
        }

        if (preg_match('/^(\d+(?:\.\d+)?)(px|rem|em)?$/i', trim((string) $value), $matches)) {
            return (int) round((float) $matches[1] * (($matches[2] ?? 'px') === 'px' ? 1 : 16));
        }

        return $fallback;
    };

    $initialWidthPx = $toPx($drawerWidth, 416);
    $minWidthPx = $toPx($minWidth, 256);
@endphp

<div
    x-data="{
        open: false,
        placement: '{{ $placement }}',
        resizable: {{ $resizable ? 'true' : 'false' }},
        width: null,
        minWidth: {{ $minWidthPx }},
        initialWidth: {{ $initialWidthPx }},
        strip: 32,
        resizeCleanup: null,
        rootElement() {
            const dialog = this.$refs ? this.$refs.dialog : null;
            const root = dialog && dialog.closest ? dialog.closest('[data-sat-drawer-root]') : null;

            return root || this.$el;
        },
        parentDrawer() {
            const root = this.rootElement();
            const parentRoot = root && root.parentElement ? root.parentElement.closest('[data-sat-drawer-root]') : null;

            return parentRoot ? window.Alpine.$data(parentRoot) : null;
        },
        currentWidth() {
            if (this.width !== null) {
                return this.width;
            }

            const dialog = this.$refs.dialog;
            if (dialog && dialog.open) {
                const measured = Math.round(dialog.getBoundingClientRect().width);
                if (measured > 0) {
                    return measured;
                }
            }

            return this.initialWidth;
        },
        applyWidth(value) {
            const next = Math.round(Math.min(Math.max(value, this.effectiveMinWidth()), window.innerWidth));
            const root = this.rootElement();
            this.width = next;
            if (root) {
                root.style.setProperty('--sat-drawer-width', next + 'px');
            }
        },
        effectiveMinWidth() {
            let min = this.minWidth;
            const root = this.rootElement();
            const children = root
                ? [...root.querySelectorAll('[data-sat-drawer-root]')]
                    .filter((el) => el.parentElement && el.parentElement.closest('[data-sat-drawer-root]') === root)
                : [];

            for (const el of children) {
                const data = window.Alpine.$data(el);
                if (! data || ! data.open) {
                    continue;
                }

                const dialog = el.querySelector(':scope > [data-sat-drawer]');
                const child = dialog && dialog.open ? Math.round(dialog.getBoundingClientRect().width) : data.currentWidth();
                if (child > 0) {
                    min = Math.max(min, child + this.strip);
                }
            }

            return min;
        },
        expandForChild(childWidth) {
            const needed = Math.min(window.innerWidth, Math.round(childWidth) + this.strip);
            if (needed > this.currentWidth()) {
                this.applyWidth(needed);
                this.syncParentWidth();
            }
        },
        syncParentWidth() {
            const parent = this.parentDrawer();
            if (parent && typeof parent.expandForChild === 'function') {
                parent.expandForChild(this.currentWidth());
            }
        },
        opened() {
            this.$nextTick(() => this.syncParentWidth());
        },
        ancestorCount() {
            let count = 0;
            let parent = this.parentDrawer();

            while (parent) {
                count++;
                parent = parent.parentDrawer();
            }

            return count;
        },
        startResize(event) {
            if (! this.resizable || ! this.$refs.dialog || ! this.$refs.dialog.open) {
                return;
            }

            event.preventDefault();
            const dialog = this.$refs.dialog;
            const startX = event.clientX;
            const startWidth = dialog.getBoundingClientRect().width;
            const placement = this.placement;
            const handle = event.currentTarget;
            const onMove = (e) => {
                const delta = placement === 'left' ? e.clientX - startX : startX - e.clientX;
                const max = Math.max(this.minWidth, window.innerWidth - this.ancestorCount() * this.strip);
                const next = Math.min(Math.max(startWidth + delta, this.effectiveMinWidth()), max);
                this.applyWidth(next);
                this.syncParentWidth();
            };
            const onEnd = () => {
                window.removeEventListener('pointermove', onMove);
                window.removeEventListener('pointerup', onEnd);
                window.removeEventListener('pointercancel', onEnd);
                if (handle.releasePointerCapture && event.pointerId !== undefined) {
                    try { handle.releasePointerCapture(event.pointerId); } catch (e) {}
                }
                this.resizeCleanup = null;
            };

            this.resizeCleanup = onEnd;
            window.addEventListener('pointermove', onMove);
            window.addEventListener('pointerup', onEnd);
            window.addEventListener('pointercancel', onEnd);
            if (handle.setPointerCapture && event.pointerId !== undefined) {
                try { handle.setPointerCapture(event.pointerId); } catch (e) {}
            }
        },
        adjustWidth(delta) {
            if (! this.resizable) {
                return;
            }

            const max = Math.max(this.minWidth, window.innerWidth - this.ancestorCount() * this.strip);
            this.applyWidth(Math.min(Math.max(this.currentWidth() + delta, this.effectiveMinWidth()), max));
            this.syncParentWidth();
        },
        backdropClick(event) {
            if (event.target !== this.$refs.dialog) {
                return;
            }

            const chain = [];
            let parent = this.parentDrawer();

            while (parent) {
                chain.push(parent);
                parent = parent.parentDrawer();
            }

            let keepRoot = null;
            for (const ancestor of chain) {
                const dialog = ancestor.$refs.dialog;
                if (! dialog) {
                    continue;
                }

                const rect = dialog.getBoundingClientRect();
                if (rect.width > 0 && event.clientX >= rect.left && event.clientX <= rect.right) {
                    keepRoot = ancestor.rootElement ? ancestor.rootElement() : (ancestor.$el || ancestor.rootEl);
                    break;
                }
            }

            if (! keepRoot) {
                this.open = false;

                return;
            }

            let current = this;
            while (current) {
                const root = current.rootElement ? current.rootElement() : (current.$el || current.rootEl);
                if (root === keepRoot) {
                    break;
                }

                const next = current.parentDrawer();
                current.open = false;
                current = next;
            }
        },
        destroy() {
            if (this.resizeCleanup) {
                this.resizeCleanup();
            }
        },
    }"
    x-effect="open ? opened() : null"
    data-sat-drawer-root
    data-placement="{{ $placement }}"
    style="--sat-drawer-width: {{ $drawerWidth }}; --sat-drawer-start: {{ $start }}; --sat-drawer-end: {{ $end }}; --sat-drawer-from: {{ $from }}; --sat-backdrop-alpha: {{ $alpha }}"
    {{ $attributes->class(['contents']) }}
>
    {{ $slot }}
</div>
