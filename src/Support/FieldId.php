<?php

declare(strict_types=1);

namespace Anzims\Satura\Support;

use Illuminate\Support\Str;
use Illuminate\View\ComponentAttributeBag;

/**
 * Стабильный id поля ввода.
 *
 * Случайный id менялся на каждом рендере. В Livewire это значит, что после
 * обновления (например, от `wire:model.live`) у поля оказывался другой id,
 * а у подписи — другой `for`: morph видел изменившуюся разметку, пересобирал
 * узел, и поле теряло фокус и позицию каретки.
 *
 * Поэтому id выводится из `name` или `wire:model` и одинаков на всех
 * рендерах. Случайный остаётся только когда ни id, ни name, ни wire:model
 * не заданы — как было раньше.
 */
final class FieldId
{
    /**
     * @param  string  $component  префикс компонента: input, select, radio…
     * @param  string|null  $discriminator  чем различать варианты с одинаковым
     *                                      name (у радио и чекбоксов это подпись)
     */
    public static function make(ComponentAttributeBag $attributes, string $component, ?string $discriminator = null): string
    {
        $explicit = $attributes->get('id');

        if ($explicit !== null && $explicit !== '') {
            return (string) $explicit;
        }

        $base = $attributes->get('name') ?? self::model($attributes);

        if ($base === null || $base === '') {
            return 'sat-'.$component.'-'.Str::random(10);
        }

        $slug = trim((string) preg_replace('/[^a-z0-9]+/', '-', Str::lower((string) $base)), '-');

        $id = 'sat-'.$component.'-'.($slug !== '' ? $slug : substr(md5((string) $base), 0, 8));

        if ($discriminator !== null && $discriminator !== '') {
            $id .= '-'.substr(md5($discriminator), 0, 8);
        }

        return $id;
    }

    private static function model(ComponentAttributeBag $attributes): ?string
    {
        foreach ($attributes->getAttributes() as $key => $value) {
            if ($key === 'wire:model' || str_starts_with($key, 'wire:model.')) {
                return is_string($value) ? $value : null;
            }
        }

        return null;
    }
}
