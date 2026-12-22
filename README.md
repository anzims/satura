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
| Действия | `copy-button`, `cell-action` |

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

### Выдвигающаяся панель

`<x-sat::drawer>` — панель у края на нативном `<dialog>`: `placement` (`left|right`, по умолчанию `right`), `width` (`sm|md|lg|xl` или CSS-длина), `dim` (`none|sm|md|lg` — затемнение фона).

Панель можно менять по ширине: `resizable` (по умолчанию `true`) добавляет ручку у внутреннего края (`role="separator"`, перетаскивание мышью/пальцем и стрелки клавиатуры). Нижняя граница — `min-width` (по умолчанию `16rem`). Ширина хранится в Alpine-состоянии панели и сохраняется при закрытии и повторном открытии.

Каскад: вложенная панель (`<x-sat::drawer>` внутри содержимого родительской) не перекрывает родителя целиком — у него остаётся видимая полоса 32px; клик по ней закрывает вложенные панели и возвращает к родительской. Если вложенную панель расширить шире родительской, родительская автоматически расширяется до ширины вложенной плюс полоса 32px (и так по всей цепочке). Вложенность на `<x-sat::drawer>` глубокая; `drawer.content` кликом по фону сам определяет ближайшего родителя под курсором.

```blade
<x-sat::drawer width="30rem" min-width="18rem">
    <x-sat::drawer.trigger>Открыть</x-sat::drawer.trigger>
    <x-sat::drawer.content title="Панель">…</x-sat::drawer.content>
</x-sat::drawer>
```

### Копирование ссылки

`<x-sat::copy-button url="https://example.test/cases/42" />` — кнопка-иконка, которая копирует `url` в буфер обмена и на `duration` мс (по умолчанию 1500) показывает галочку вместо иконки копирования. Копирование идёт через `navigator.clipboard.writeText`; при недоступном или отклонённом Clipboard API — фолбэк через `document.execCommand('copy')` с временной `textarea`, которая в открытой нативной модалке кладётся внутрь ближайшего `dialog[open]` (body в это время инертен), после чего фокус возвращается.

Пропсы: `url`, `text` (подпись для `aria-label` и тултипа, по умолчанию «Скопировать ссылку»), `tooltip` (переопределить текст тултипа; `false` — без тултипа), `copied-text` («Ссылка скопирована» — `aria-label` после копирования), `placement` (тултип, по умолчанию `top`), `size` (`3xs…3xl`, по умолчанию `2xs`), `variant` (`ghost`), `color`, `copied-color` (`green`), `icon` (`copy`), `copied-icon` (`check`), `duration`, `max-width`, `bg-opacity`. Тултип — `x-sat::tooltip` на Popover API, поэтому работает и внутри `x-sat::modal`/`x-sat::drawer`.

После успешного копирования на кнопке всплывает DOM-событие `copied` с `detail.url` (ловится на компоненте или через `.window`, например `<x-sat::copy-button url="..." x-on:copied="onCopied($event)" />`). Кнопка ставит `data-copied="1"` на время показа галочки.

### Действия поверх ячейки

`<x-sat::cell-action>` оборачивает содержимое (текст, ссылку, ячейку таблицы) и показывает набор действий при наведении (`mouseenter`) и фокусе внутри (`focusin`), скрывая по `mouseleave`/`focusout`. Оверлей абсолютный: не участвует в раскладке, не меняет ширину колонки и таблица не прыгает; скрытый оверлей имеет `visibility: hidden; pointer-events: none`.

Пропсы: `position` — `right` (справа от содержимого, по умолчанию), `left` (слева), `center`/`inset`/`overlay` (по центру, поверх содержимого, `inset: 0`); `z` (z-index, по умолчанию 20); `offset` (зазор справа/слева, по умолчанию `0.25rem`, `none` — 0); `interactive` (по умолчанию `true`; `false` — визуальное действие не перехватывает клики, например плюсик поверх кликабельной ячейки); `block` (растянуть обёртку на 100% ширины и задать `min-height: 1.25rem`, удобно для пустой ячейки по центру); `items` — массив действий вместо слота.

Действия задаются слотом `actions` (любая разметка: `x-sat::icon-button`, `x-sat::button`, `x-sat::copy-button`, `x-sat::dropdown`, `x-sat::tooltip` и т.п.) или массивом `items`. Элемент массива:

```php
[
    'icon' => 'copy',              // имя иконки Satura
    'text' => 'Добавить',          // необязательная подпись кнопки
    'label' => 'Скопировать',      // aria-label и текст тултипа по умолчанию
    'tooltip' => 'Скопировать',    // false — без тултипа
    'placement' => 'top',
    'variant' => 'ghost',          // ghost|soft|outline|solid|tint|...
    'color' => 'accent',
    'size' => '2xs',
    'href' => '/open',             // ссылка вместо кнопки
    'click' => 'copyUrl()',        // x-on:click
    'wireClick' => 'add(1)',       // wire:click
    'attributes' => ['data-test' => 'copy'],
]
```

```blade
<x-sat::cell-action position="right">
    <a href="/cases/42">Дело № 42</a>
    <x-slot:actions>
        <x-sat::copy-button url="https://example.test/cases/42" />
        <x-sat::icon-button icon="plus" size="2xs" label="Добавить" />
    </x-slot:actions>
</x-sat::cell-action>

<x-sat::cell-action position="center" :interactive="false" block>
    <span>Пустая ячейка</span>
    <x-slot:actions><x-sat::icon name="plus" size="3xs" /></x-slot:actions>
</x-sat::cell-action>
```

Действия доступны с клавиатуры: фокус на содержимом открывает оверлей, `Tab` переводит фокус на кнопки действий; при уходе фокуса из обёртки оверлей скрывается. Внутри действий работают `x-sat::tooltip` (Popover API, в том числе поверх `x-sat::modal`) и кнопки ДС.

## Satura Pro

Расширенные компоненты — таблицы, деревья, канбан, календарь, графики, мастер шагов и продвинутые поля — поставляются отдельным пакетом `anzims/satura-pro` по подписке.

## Лицензия

MIT. См. [LICENSE](LICENSE).
