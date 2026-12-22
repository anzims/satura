# Changelog

Формат — [Keep a Changelog](https://keepachangelog.com/ru/1.1.0/), версии по SemVer.

## Unreleased

### Added

- `x-sat::copy-button` — кнопка копирования ссылки `url`: Clipboard API с
  фолбэком через `execCommand('copy')` и временную `textarea` внутри
  ближайшего `dialog[open]` (работает внутри `x-sat::modal`); на 1.5 с
  (`duration`) меняет иконку на галочку, обновляет `aria-label`, шлёт
  событие `copied` с `detail.url`, ставит `data-copied`. Пропсы `text`,
  `tooltip`/`placement`, `copied-text`, `size`, `variant`, `color`,
  `copied-color`, `icon`, `copied-icon`; тултип на Popover API.
- `x-sat::cell-action` — абсолютный оверлей действий для ячейки/элемента:
  показ по hover и focus-within без влияния на ширину колонки и раскладку,
  скрытие по mouseleave/focusout, `pointer-events: none` у скрытого.
  Позиция `position` (`right|left|center/inset/overlay`), `z`, `offset`,
  `interactive` (визуальный пассивный оверлей), `block`; действия — слотом
  `actions` или массивом `items` (иконки/кнопки/ссылки, тултипы, `click`,
  `wireClick`, `attributes`). Совместим с `x-sat::tooltip` (Popover API) и
  модалками.
- Иконка `copy` в `x-sat::icon`.
- `x-sat::drawer`: каждая панель изменяет ширину перетаскиванием ручки у
  внутреннего края или стрелками клавиатуры; `resizable` (по умолчанию
  `true`), `min-width` (по умолчанию `16rem`). В каскаде вложенная панель
  оставляет родительской видимую полосу 32px — клик по ней закрывает
  вложенные панели и возвращает к родительской; расширение вложенной панели
  расширяет родительскую (и всю цепочку) на её ширину плюс полосу.
- `x-sat::tabs`: проп `gap` (`none|xs|sm|md|lg`, по умолчанию `sm` =
  `gap-1`) управляет расстоянием между вкладками; `wrap` (bool, по умолчанию
  `true`) при `false` вместо `flex-wrap` выводит
  `flex-nowrap overflow-x-auto overflow-y-hidden whitespace-nowrap` — полоса
  вкладок остаётся в одну строку (подписи не переносятся) с горизонтальной
  прокруткой без вертикального скроллбара.
- `x-sat::tabs.trigger`: проп `padding` (`xs|sm|md|lg`, по умолчанию `md` =
  `px-3 py-2`) задаёт внутренние отступы вкладки (`xs` — `px-1.5 py-1`,
  `sm` — `px-2 py-1.5`, `md` — `px-3 py-2`, `lg` — `px-4 py-2.5`).
- `x-sat::tabs` принимает `active` — серверно-управляемую активную вкладку
  (Livewire): значение приходит в `data-active` на корне, `x-data` статичен
  и читает начальное значение из `data-active` в `init()`; `MutationObserver`
  синхронизирует Alpine после morph/ререндера без переинициализации `x-data`.
  Без `active` разметка прежняя (`default`).
- `x-sat::tabs.trigger`: `tone` — палитра Colors для статусной заливки
  (активная — `soft` + цветная линия, неактивная — `ghost`), а также
  `active-class` и `inactive-class` для явных классов состояния (перекрывают
  `tone`/`color`/`text-color`).
- `x-sat::chip` — переключаемый/удаляемый фильтр-чип: `selected`, `removable`,
  `color` (палитра для выбранного состояния), `size` (`xs|sm|md|lg`),
  `remove-label`, `remove-attributes`; атрибуты (`wire:click`, `x-on:click`,
  `disabled`, `class`) проходят на кнопку, крестик удаления шлёт всплывающее
  `chip-remove` или своё событие из `remove-attributes`.
- `x-sat::prose` — обёртка типографики для отрендеренного Markdown/HTML:
  заголовки h1–h6, абзацы, списки, цитаты, ссылки, `code`/`pre`, таблицы,
  изображения, `hr`. Размеры `size="sm"|"base"`, цвета и фон — на токенах
  Satura, тёмная тема переключается вместе с ними.
- Иконки `download`, `file`, `upload` в `x-sat::icon`.
- `x-sat::button` и `x-sat::icon-button` принимают `href` и рендерят
  `<a href="…">` с теми же классами и состояниями (без `type` и `disabled`).
- `x-sat::tabs.trigger` прокидывает атрибуты на `<button>` (`wire:click`,
  `disabled`, `x-*` и т. п.) и шлёт всплывающее `tab-changed` с `{ name }`.
  Свой `x-on:click` выполняется после переключения вкладки.
- `x-sat::modal` принимает `open` — начальное состояние для модалки, которую
  открывает сервер (Livewire): `<x-sat::modal :open="true">`.
- Модалка в модалке: вложенный `<dialog>` встаёт в top layer поверх
  родительского, родительский остаётся открытым. Порядок — порядок `showModal()`.

### Fixed

- Подсказка `x-sat::tooltip` показывается в top layer через Popover API
  (`popover="manual"`, `showPopover()`/`hidePopover()`), поэтому не уходит
  под открытые нативные `<dialog>` — `x-sat::modal`, `x-sat::drawer` и
  вложенные модалки. При закрытии диалога плашка скрывается; клики по
  триггеру внутри диалога работают как обычно.
- Подсказка переживает `morph` Livewire: у плашки стабильный
  `wire:key="satura-tooltip"`. Её `id` генерируется заново на каждом
  рендере, а `morph` сравнивает узлы по `id`: без ключа плашка заменялась
  клоном без Alpine-скоупа, выпадала в левый верхний угол экрана и висела
  видимой, а сама подсказка у бейджа переставала открываться.
  `aria-describedby` при показе обновляется по актуальному `id` из DOM.
- Атрибут `open` снимался при `morph` Livewire, и диалог закрывался после
  перерисовки компонента. У `<dialog>` теперь `wire:ignore.self`.
- `showModal()` не вызывается повторно, если диалог уже открыт.
- На закрытие (крестик, Esc, клик по фону) компонент шлёт всплывающее
  `sat-modal-close`: серверный компонент закрывает своё окно по этому событию.

## 0.1.0

Первый публичный релиз ядра.

- Компоненты: элементы интерфейса, формы, навигация, оверлеи, подсказки.
- Дизайн-токены и генератор палитр `satura:theme`.
- Поддержка тёмной темы, шкала размеров `3xs…3xl`, палитры Tailwind и акцент из темы.

Компоненты данных (таблицы, деревья, канбан, календарь, графики, мастер) вынесены в `anzims/satura-pro`.
