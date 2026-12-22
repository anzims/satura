@if ($isLink)
    <a
        href="{{ $href }}"
        class="{{ $class }}"
        @if ($label !== null && $label !== '' && ! $hasAria) aria-label="{{ $label }}" @endif
        {!! $attrs !!}
    >
@else
    <button
        type="button"
        class="{{ $class }}"
        @if ($label !== null && $label !== '' && ! $hasAria) aria-label="{{ $label }}" @endif
        {!! $attrs !!}
    >
@endif
@if ($icon !== null && $icon !== '')
    <x-sat::icon :name="$icon" :size="$size" />
@endif
@if ($text !== null && $text !== '')
    <span>{{ $text }}</span>
@endif
@if ($isLink)
    </a>
@else
    </button>
@endif
