@props([
    'type' => 'text',
    'size' => 'md',
    'color' => 'accent',
    'label' => null,
    'hint' => null,
    'error' => null,
    'invalid' => null,
    'clearable' => false,
])

@php
    $id = \Anzims\Satura\Support\FieldId::make($attributes, 'input');
    $hasError = filled($error) || (bool) $invalid;

    $field = $hasError
        ? 'border-ui-danger focus:border-ui-danger focus:ring-ui-danger/30'
        : \Anzims\Satura\Support\Colors::field($color);

    // Крестик бесполезен, если поле нельзя изменить.
    $showClear = $clearable && ! $attributes->has('disabled') && ! $attributes->has('readonly');
@endphp

<div class="grid content-start gap-1.5">
    @if ($label)
        <x-sat::label :for="$id" :required="$attributes->has('required')">{{ $label }}</x-sat::label>
    @endif

    <div
        @if ($showClear)
            class="relative"
            x-data="{
                filled: false,
                armedAt: 0,
                init() { this.filled = this.$refs.field.value !== ''; },
                sync() { this.filled = this.$refs.field.value !== ''; },
                clear() {
                    const el = this.$refs.field;
                    if (el.value === '') return;
                    el.value = '';
                    this.filled = false;
                    // Нативные события будят wire:model вместе с его debounce.
                    el.dispatchEvent(new Event('input', { bubbles: true }));
                    el.dispatchEvent(new Event('change', { bubbles: true }));
                    el.focus();
                },
                escape() {
                    // В открытом диалоге Escape принадлежит диалогу, иначе
                    // двойной Escape закрыл бы модалку вместе с очисткой.
                    if (this.$refs.field.closest('dialog[open]')) return;
                    const now = Date.now();
                    if (now - this.armedAt < 700) {
                        this.armedAt = 0;
                        this.clear();
                    } else {
                        this.armedAt = now;
                    }
                },
            }"
            x-on:input="sync()"
            x-on:keydown.escape="escape()"
        @endif
    >
        <input
            id="{{ $id }}"
            type="{{ $type }}"
            @if ($hasError) aria-invalid="true" @endif
            @if ($showClear) x-ref="field" @endif
            {{ $attributes->except('id')->class([
                'block w-full border bg-ui-surface text-ui-fg transition-colors',
                'focus:outline-none focus:ring-2',
                'placeholder:text-ui-muted',
                'disabled:cursor-not-allowed disabled:bg-ui-bg disabled:text-ui-muted',
                'readonly:bg-ui-bg readonly:text-ui-muted',
                $field,
                \Anzims\Satura\Support\Sizes::radiusFor($size),
                \Anzims\Satura\Support\Sizes::fieldFor($size),
                $showClear ? 'pr-10' : '',
            ]) }}
        >

        @if ($showClear)
            <button
                type="button"
                x-cloak
                x-show="filled"
                x-on:mousedown.prevent
                x-on:click="clear()"
                aria-label="Очистить"
                title="Очистить"
                class="absolute inset-y-0 right-1.5 my-auto flex size-6 items-center justify-center rounded text-ui-muted transition-colors hover:text-ui-fg focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ui-accent"
            >
                <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        @endif
    </div>

    @if (filled($error))
        <x-sat::error :message="$error" />
    @elseif ($hint)
        <p class="text-ui-sm text-ui-muted">{{ $hint }}</p>
    @endif
</div>
