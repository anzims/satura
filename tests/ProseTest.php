<?php

declare(strict_types=1);

it('styles rendered markup with satura tokens', function (): void {
    $html = html_entity_decode((string) $this->blade(
        '<x-sat::prose><h1>Заголовок</h1><p>Текст <a href="#">ссылка</a></p></x-sat::prose>'
    ));

    expect($html)->toContain('text-ui-base');
    expect($html)->toContain('text-ui-fg');
    expect($html)->toContain('leading-relaxed');
    expect($html)->toContain('overflow-x-auto');
    expect($html)->toContain('Заголовок');
    expect($html)->toContain('Текст');

    expect($html)->toContain('[&_h1]:text-[2em]');
    expect($html)->toContain('[&_h1]:font-semibold');
    expect($html)->toContain('[&_h6]:text-ui-muted');
    expect($html)->toContain('[&_p]:my-[0.75em]');
    expect($html)->toContain('[&_a]:text-ui-accent');
    expect($html)->toContain('[&_a]:underline');
});

it('covers lists, quotes, code, tables and images', function (): void {
    $html = html_entity_decode((string) $this->blade(
        '<x-sat::prose><ul><li>пункт</li></ul><blockquote>цитата</blockquote><pre><code>x = 1</code></pre><table><thead><tr><th>Колонка</th></tr></thead><tbody><tr><td>Ячейка</td></tr></tbody></table><img src="/a.png" alt=""><hr></x-sat::prose>'
    ));

    expect($html)->toContain('[&_ul]:list-disc');
    expect($html)->toContain('[&_ol]:list-decimal');
    expect($html)->toContain('[&_li::marker]:text-ui-muted');
    expect($html)->toContain('[&_blockquote]:border-s-2');
    expect($html)->toContain('[&_blockquote]:text-ui-muted');
    expect($html)->toContain('[&_:not(pre)>code]:bg-ui-inset');
    expect($html)->toContain('[&_pre]:overflow-x-auto');
    expect($html)->toContain('[&_pre_code]:bg-transparent');
    expect($html)->toContain('[&_table]:w-full');
    expect($html)->toContain('[&_th]:bg-ui-bg');
    expect($html)->toContain('[&_td]:border-ui-border');
    expect($html)->toContain('[&_img]:max-w-full');
    expect($html)->toContain('[&_hr]:border-ui-border');
});

it('renders a small variant and falls back to base', function (): void {
    $small = html_entity_decode((string) $this->blade('<x-sat::prose size="sm">Мелкий</x-sat::prose>'));
    expect($small)->toContain('text-ui-sm');
    expect($small)->not->toContain('text-ui-base');

    $unknown = html_entity_decode((string) $this->blade('<x-sat::prose size="xl">Текст</x-sat::prose>'));
    expect($unknown)->toContain('text-ui-base');
});

it('merges attributes onto the root element', function (): void {
    $html = (string) $this->blade('<x-sat::prose id="preview" class="mt-4" data-preview>Текст</x-sat::prose>');

    expect($html)->toContain('id="preview"');
    expect($html)->toContain('mt-4');
    expect($html)->toContain('data-preview');
    expect($html)->toContain('text-ui-fg');
});
