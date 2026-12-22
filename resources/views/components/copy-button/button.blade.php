<x-sat::icon-button
    :size="$size"
    :variant="$variant"
    :color="$color"
    x-on:click.stop.prevent="copy($event.currentTarget)"
    data-copy-url="{{ $url }}"
    x-bind:data-copied="copied ? '1' : null"
    aria-label="{{ $text }}"
    x-bind:aria-label="copied ? {{ $copiedTextJson }} : {{ $textJson }}"
>
    <x-sat::icon :name="$icon" :size="$size" x-show="! copied" />
    <x-sat::icon :name="$copiedIcon" :size="$size" :color="$copiedColor" x-show="copied" x-cloak />
</x-sat::icon-button>
