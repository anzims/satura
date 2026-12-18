@props([
    'size' => 'base',
])

@php
    $sizes = [
        'sm' => 'text-ui-sm',
        'base' => 'text-ui-base',
    ];

    $sizeClass = $sizes[$size] ?? $sizes['base'];
@endphp

<div
    {{ $attributes->class([
        'min-w-0 break-words overflow-x-auto text-ui-fg leading-relaxed',
        $sizeClass,
        '[&>:first-child]:mt-0 [&>:last-child]:mb-0',
        '[&_h1]:mt-[1.6em] [&_h1]:mb-[0.6em] [&_h1]:text-[2em] [&_h1]:leading-tight [&_h1]:font-semibold [&_h1]:tracking-tight',
        '[&_h2]:mt-[1.4em] [&_h2]:mb-[0.5em] [&_h2]:text-[1.5em] [&_h2]:leading-tight [&_h2]:font-semibold [&_h2]:tracking-tight',
        '[&_h3]:mt-[1.25em] [&_h3]:mb-[0.4em] [&_h3]:text-[1.25em] [&_h3]:leading-snug [&_h3]:font-semibold',
        '[&_h4]:mt-[1.15em] [&_h4]:mb-[0.35em] [&_h4]:text-[1.1em] [&_h4]:font-semibold',
        '[&_h5]:mt-[1.1em] [&_h5]:mb-[0.3em] [&_h5]:text-[1em] [&_h5]:font-semibold',
        '[&_h6]:mt-[1.1em] [&_h6]:mb-[0.3em] [&_h6]:text-[0.875em] [&_h6]:font-semibold [&_h6]:uppercase [&_h6]:tracking-wide [&_h6]:text-ui-muted',
        '[&_p]:my-[0.75em]',
        '[&_a]:text-ui-accent [&_a]:underline [&_a]:underline-offset-2 [&_a]:transition-opacity [&_a]:hover:opacity-80',
        '[&_strong]:font-semibold [&_b]:font-semibold [&_em]:italic [&_i]:italic',
        '[&_del]:text-ui-muted [&_del]:line-through',
        '[&_ul]:my-[0.75em] [&_ul]:list-disc [&_ul]:ps-[1.5em] [&_ol]:my-[0.75em] [&_ol]:list-decimal [&_ol]:ps-[1.5em]',
        '[&_li]:my-[0.25em] [&_li::marker]:text-ui-muted [&_li>ul]:my-[0.25em] [&_li>ol]:my-[0.25em] [&_li>p]:my-[0.35em]',
        '[&_blockquote]:my-[1em] [&_blockquote]:border-s-2 [&_blockquote]:border-ui-border-strong [&_blockquote]:ps-[1em] [&_blockquote]:text-ui-muted [&_blockquote]:italic [&_blockquote>p]:my-0',
        '[&_hr]:my-[2em] [&_hr]:border-ui-border',
        '[&_:not(pre)>code]:rounded-ui-sm [&_:not(pre)>code]:bg-ui-inset [&_:not(pre)>code]:px-[0.3em] [&_:not(pre)>code]:py-[0.1em] [&_:not(pre)>code]:font-mono [&_:not(pre)>code]:text-[0.875em]',
        '[&_pre]:my-[1em] [&_pre]:overflow-x-auto [&_pre]:rounded-ui-md [&_pre]:border [&_pre]:border-ui-border [&_pre]:bg-ui-inset [&_pre]:p-[1em] [&_pre]:text-ui-xs [&_pre]:leading-relaxed',
        '[&_pre_code]:bg-transparent [&_pre_code]:p-0 [&_pre_code]:font-mono [&_pre_code]:text-[1em]',
        '[&_table]:my-[1em] [&_table]:w-full [&_table]:border-collapse [&_table]:text-[0.95em]',
        '[&_th]:border [&_th]:border-ui-border [&_th]:bg-ui-bg [&_th]:px-[0.75em] [&_th]:py-[0.5em] [&_th]:text-start [&_th]:font-semibold',
        '[&_td]:border [&_td]:border-ui-border [&_td]:px-[0.75em] [&_td]:py-[0.5em] [&_td]:align-top',
        '[&_caption]:mt-[0.5em] [&_caption]:text-ui-xs [&_caption]:text-ui-muted',
        '[&_img]:my-[1em] [&_img]:h-auto [&_img]:max-w-full [&_img]:rounded-ui-md',
        '[&_figcaption]:mt-[0.5em] [&_figcaption]:text-ui-xs [&_figcaption]:text-ui-muted',
        '[&_mark]:bg-ui-accent/15 [&_mark]:px-[0.15em] [&_mark]:text-ui-fg',
    ]) }}
>
    {{ $slot }}
</div>
