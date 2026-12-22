@props([
    'url',
    'text' => 'Скопировать ссылку',
    'tooltip' => null,
    'copiedText' => 'Ссылка скопирована',
    'placement' => 'top',
    'size' => '2xs',
    'variant' => 'ghost',
    'color' => 'accent',
    'copiedColor' => 'green',
    'icon' => 'copy',
    'copiedIcon' => 'check',
    'duration' => 1500,
    'maxWidth' => 'sm',
    'bgOpacity' => 100,
])

@php
    $duration = max(0, (int) $duration);
    $tipText = $tooltip === null ? $text : $tooltip;
    $showTooltip = $tipText !== null && $tipText !== false && $tipText !== '';
    $urlJson = \Illuminate\Support\Js::from((string) $url);
    $copiedTextJson = \Illuminate\Support\Js::from((string) $copiedText);
    $textJson = \Illuminate\Support\Js::from((string) $text);
@endphp

<span
    x-data="{
        copied: false,
        timer: null,
        copy(el) {
            const url = {{ $urlJson }};

            const done = () => {
                this.copied = true;
                clearTimeout(this.timer);
                this.timer = setTimeout(() => { this.copied = false; }, {{ $duration }});

                const host = el || this.$el;
                if (host && host.dispatchEvent) {
                    host.dispatchEvent(new CustomEvent('copied', { detail: { url }, bubbles: true }));
                }
            };

            const fallback = () => {
                const host = (el && el.closest('dialog[open]')) || document.body;
                const prev = document.activeElement;
                const ta = document.createElement('textarea');
                ta.value = url;
                ta.setAttribute('readonly', '');
                ta.style.position = 'fixed';
                ta.style.top = '0';
                ta.style.left = '0';
                ta.style.opacity = '0';
                ta.style.pointerEvents = 'none';
                host.appendChild(ta);
                ta.focus();
                ta.select();
                ta.setSelectionRange(0, url.length);
                let ok = false;
                try { ok = document.execCommand('copy'); } catch (e) { ok = false; }
                host.removeChild(ta);
                if (prev && typeof prev.focus === 'function') { prev.focus(); }
                return ok;
            };

            if (window.isSecureContext && navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(url).then(done).catch(() => { if (fallback()) { done(); } });
            } else if (fallback()) {
                done();
            }
        },
        destroy() {
            clearTimeout(this.timer);
        },
    }"
    {{ $attributes->class(['inline-flex']) }}
>
    @php
        $buttonData = [
            'size' => $size,
            'variant' => $variant,
            'color' => $color,
            'copiedColor' => $copiedColor,
            'icon' => $icon,
            'copiedIcon' => $copiedIcon,
            'url' => $url,
            'text' => $text,
            'copiedTextJson' => $copiedTextJson,
            'textJson' => $textJson,
        ];
    @endphp
    @if ($showTooltip)
        <x-sat::tooltip :text="$tipText" :placement="$placement" :max-width="$maxWidth" :bg-opacity="$bgOpacity">
            @include('satura::components.copy-button.button', $buttonData)
        </x-sat::tooltip>
    @else
        @include('satura::components.copy-button.button', $buttonData)
    @endif
</span>
