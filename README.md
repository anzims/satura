# Satura

Дизайн-система для Laravel 13 и Livewire 4: токены, Blade-компоненты и Livewire-виджеты.

Пакет не строится на сторонних UI-библиотеках: только Tailwind CSS 4, Alpine (в составе Livewire) и собственные токены.

## Установка

```bash
composer require anzims/satura
```

## Стили

```css
@import '../../vendor/anzims/satura/resources/css/satura.css';
@source  '../../vendor/anzims/satura/resources/views';
@source  '../../vendor/anzims/satura/src';
```

Строки `@source` обязательны: Tailwind собирает утилиты у потребителя и без них классы из шаблонов пакета не попадут в CSS.

Тёмная тема включается классом `dark` на `<html>` или `<body>` (`config/satura.php`).

## Настройка

```bash
php artisan vendor:publish --tag=satura-config
php artisan satura:theme --base=zinc --accent=blue
```

Префикс компонентов по умолчанию — `sat`, то есть `<x-sat::button>`.

## Компоненты

| Группа | Компоненты |
|---|---|
| Элементы | `button`, `icon-button`, `icon`, `close`, `badge`, `chip`, `spinner`, `divider`, `skeleton`, `progress`, `avatar`, `avatar-group`, `card`, `alert`, `empty-state`, `prose` |
| Формы | `input`, `textarea`, `select`, `checkbox`, `radio`, `toggle`, `field`, `label`, `error`, `autocomplete`, `color-picker` |
| Навигация | `breadcrumbs`, `pagination`, `accordion`, `tabs`, `steps` |
| Оверлеи | `dropdown`, `menu`, `context-menu`, `popover`, `tooltip`, `modal`, `drawer`, `toast` |

Подробные примеры — в репозитории демо-страницы (приватный проект).

### Вкладки

`<x-sat::tabs default="one">` — неуправляемый режим (клик переключает Alpine-состояние и шлёт `tab-changed`). `<x-sat::tabs :active="$tab" wire:model...>` — серверно-управляемая вкладка: значение приходит пропом `active` и атрибутом `data-active` на корне; `x-data` статичен, начальное значение читается из `data-active` в `init()`, а после morph Livewire Alpine обновляет `active` через `MutationObserver` без переинициализации `x-data`.

`x-sat::tabs` также принимает `gap` (`none|xs|sm|md|lg`, по умолчанию `sm` = `gap-1`) и `wrap` (по умолчанию `true`; `:wrap="false"` заменяет `flex-wrap` на `flex-nowrap overflow-x-auto overflow-y-hidden whitespace-nowrap` — полоса вкладок остаётся в одну строку с горизонтальной прокруткой без вертикального скроллбара).

`x-sat::tabs.trigger`: `name`, `color`, `text-color`, `tone` (имя палитры `Colors`, например `green`, `blue`, `gray` — заливка активной вкладки `soft`, неактивной `ghost`), `active-class` и `inactive-class` (строки классов, перекрывают остальные настройки состояния), `padding` (`xs|sm|md|lg`, по умолчанию `md` = `px-3 py-2`; `xs` — `px-1.5 py-1`, `sm` — `px-2 py-1.5`, `lg` — `px-4 py-2.5`). Атрибуты (`wire:click`, `disabled`, `x-on:click`) уходят на кнопку; свой `x-on:click` выполняется после переключения.

### Чип

```blade
<x-sat::chip :selected="$active" wire:click="toggleStatus('open')">Открытые</x-sat::chip>
<x-sat::chip selected removable wire:click="toggle('year')" :remove-attributes="['wire:click' => 'removeFilter(\'year\')']">2026</x-sat::chip>
```

Пропсы: `selected` (`null` — статичный чип без `aria-pressed`, `true|false` — переключаемый), `removable`, `color` (палитра выбранного состояния, по умолчанию `accent`), `size` (`xs|sm|md|lg`), `type`, `remove-label`, `remove-attributes` (атрибуты кнопки-крестика; без своего `x-on:click` крестик шлёт всплывающее `chip-remove`). У `removable` корень — `<span>`, а `wire:*`/`x-on:*` — на кнопке-подписи; `class`/`style`/`id`/`wire:key` остаются на обёртке.

## Satura Pro

Расширенные компоненты — таблицы, деревья, канбан, календарь, графики, мастер шагов и продвинутые поля — поставляются отдельным пакетом `anzims/satura-pro` по подписке.

## Лицензия

MIT. См. [LICENSE](LICENSE).
