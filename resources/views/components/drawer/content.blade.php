@props([
    'title' => null,
    'description' => null,
])

<dialog
    data-sat-drawer
    x-ref="dialog"
    x-effect="open ? $refs.dialog.showModal() : ($refs.dialog.open && $refs.dialog.close())"
    x-on:close="open = false"
    x-on:click="backdropClick($event)"
    style="inset-inline-start: var(--sat-drawer-start); inset-inline-end: var(--sat-drawer-end);"
    {{ $attributes->class([
        'fixed inset-y-0 m-0 h-dvh max-h-none w-[var(--sat-drawer-width)] max-w-full overflow-hidden border border-ui-border bg-ui-surface p-0 text-ui-fg shadow-xl backdrop:bg-neutral-950/50 dark:backdrop:bg-black/75',
    ]) }}
>
    <div
        data-sat-drawer-handle
        x-show="resizable"
        x-cloak
        role="separator"
        aria-orientation="vertical"
        aria-label="Изменить ширину панели"
        :aria-valuenow="Math.round(currentWidth())"
        tabindex="0"
        x-on:pointerdown="startResize($event)"
        x-on:keydown.left.prevent="adjustWidth(placement === 'right' ? 16 : -16)"
        x-on:keydown.right.prevent="adjustWidth(placement === 'left' ? 16 : -16)"
        :style="'position: absolute; top: 0; bottom: 0; width: 8px; cursor: ew-resize; touch-action: none; z-index: 20; ' + (placement === 'left' ? 'right: 0;' : 'left: 0;')"
    >
        <span
            x-on:mouseenter="$el.style.backgroundColor = 'var(--ui-accent)'"
            x-on:mouseleave="$el.style.backgroundColor = 'var(--ui-border-strong)'"
            style="position: absolute; top: 50%; left: 50%; width: 2px; height: 32px; transform: translate(-50%, -50%); border-radius: 9999px; background: var(--ui-border-strong);"
        ></span>
    </div>

    <div class="flex h-full flex-col">
        <div class="flex items-start justify-between gap-3 border-b border-ui-border px-4 py-3">
            <div class="grid gap-0.5">
                @if ($title)
                    <h2 class="text-base font-medium">{{ $title }}</h2>
                @endif
                @if ($description)
                    <p class="text-ui-sm text-ui-muted">{{ $description }}</p>
                @endif
                {{ $header ?? '' }}
            </div>

            <button
                type="button"
                aria-label="Закрыть"
                x-on:click="open = false"
                class="inline-flex size-6 shrink-0 cursor-pointer items-center justify-center rounded-full text-ui-muted transition-colors hover:bg-ui-bg hover:text-ui-fg focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ui-accent"
            >
                <x-sat::icon name="x-mark" size="2xs" />
            </button>
        </div>

        <div class="flex-1 overflow-y-auto px-4 py-3 text-ui-sm">
            {{ $slot }}
        </div>

        @isset($footer)
            <div class="flex flex-wrap items-center justify-end gap-2 border-t border-ui-border px-4 py-3">
                {{ $footer }}
            </div>
        @endisset
    </div>
</dialog>