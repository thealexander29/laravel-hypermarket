# Гипермаркет — Интернет-магазин на Laravel 13 и Vue 3

Интернет-магазин (гипермаркет) с админ-панелью, построенный на стеке **Laravel 13 + Vue 3 + Inertia.js**.

## Стек технологий

| Компонент | Технология | Версия |
|-----------|-----------|--------|
| Backend | Laravel 13 (PHP 8.3+) | ^13.0 |
| Frontend | Vue 3 (Options API) | ^3.4 |
| SSR Router | Inertia.js (server-side) | ^2.0 |
| Роуты в Vue | Ziggy | ^2.0 |
| Сборщик | Vite | ^8.0 |
| CSS | Tailwind CSS | ^3.2 |
| Оплата | YooKassa SDK | ^3.15 |
| Доставка | CDEK SDK | — |
| Отладка | Laravel Telescope | ^5.22 |
| API Auth | Laravel Sanctum | ^4.0 |

## Архитектура

Проект построен на модульной архитектуре с чётким разделением слоёв:

```
┌─────────────────────────────────────────────────┐
│                   Frontend (Vue 3)                │
│  ┌─────────────┐  ┌──────────────┐  ┌────────┐  │
│  │   Pages      │  │  Layouts     │  │Compo-  │  │
│  │  (Inertia)   │  │  (Admin/     │  │ nents  │  │
│  │              │  │   Client)    │  │        │  │
│  └──────┬───────┘  └──────────────┘  └───┬────┘  │
│         │ Ziggy (route())                 │        │
└─────────┼─────────────────────────────────┼───────┘
          │ Inertia HTTP                    │ Axios
          ▼                                 ▼
┌─────────────────────────────────────────────────┐
│                   Backend (Laravel 13)           │
│  ┌──────────┐  ┌──────────┐  ┌───────────────┐  │
│  │ Routes   │→ │Controllers│→│  Services     │  │
│  │ (modular)│  │  (thin)   │  │ (static meth) │  │
│  └──────────┘  └──────────┘  └───────┬───────┘  │
│                                       │           │
│  ┌──────────┐  ┌──────────┐  ┌───────┴───────┐  │
│  │ Mappers  │  │ Resources│  │   Models      │  │
│  │ (Inertia)│  │ (JSON)   │  │ (Eloquent)    │  │
│  └──────────┘  └──────────┘  └───────┬───────┘  │
│                                       │           │
│  ┌──────────┐  ┌──────────┐  ┌───────┴───────┐  │
│  │  Filters │  │  Enums   │  │  Components   │  │
│  │ (query)  │  │ (status) │  │ (Strategy)    │  │
│  └──────────┘  └──────────┘  └───────────────┘  │
└─────────────────────────────────────────────────┘
```

### Слои приложения

| Слой | Расположение | Назначение |
|------|-------------|-----------|
| **Routes** | `routes/` | Модульная маршрутизация: `web.php`, `client.php`, `admin.php`, `auth.php` |
| **Controllers** | `app/Http/Controllers/` | Тонкая обёртка: Inertia для страниц, JSON для API-действий |
| **Services** | `app/Services/` | Бизнес-логика — статические методы с транзакциями |
| **Mappers** | `app/Mappers/` | Трансформация моделей для Inertia (Admin/Client) |
| **Resources** | `app/Http/Resources/` | Трансформация для JSON-ответов (JsonResource) |
| **Models** | `app/Models/` | Eloquent-модели с PHP 8 атрибутами, observers, accessors |
| **Enums** | `app/Enums/` | Перечисления по доменам (Order, Cart, Delivery, Payment...) |
| **Filters** | `app/Http/Filters/` | Фильтрация запросов (integer/select/checkbox) |
| **Components** | `app/Components/` | Strategy pattern: Delivery, Shipping, Payment, ShippingMethod |
| **Requests** | `app/Http/Requests/` | Валидация форм (Admin/Client) |
| **Exceptions** | `app/Exceptions/` | Доменные исключения (Cart, Order, Delivery...) |

## Функциональность

### Клиентская часть

- **Каталог** — категории, продукты, группировки, параметры
- **Фильтрация** — по числовым диапазонам, выпадающим спискам, чекбоксам
- **Корзина** — добавление, изменение количества, резервирование
- **Оформление заказа** — контакты, выбор доставки и оплаты
- **Оплата** — интеграция с YooKassa
- **Доставка** — интеграция с CDEK, самовывоз
- **Личный кабинет** — история заказов, профиль
- **Хлебные крошки** — навигация по категориям

### Админ-панель

- **Управление продуктами** — CRUD, репликация, параметры, изображения
- **Управление категориями** — иерархическая структура, хлебные крошки
- **Управление заказами** — просмотр, статусы, отправка в CDEK
- **Управление параметрами** — типы (integer/select/checkbox), значения
- **Управление группами продуктов**
- **Управление складами**
- **Управление пользователями** — роли, регионы

## Структура проекта

```
├── app/
│   ├── Components/              # Strategy: Delivery, Shipping, Payment...
│   ├── Console/Commands/        # Artisan команды
│   ├── Enums/                   # Перечисления по доменам
│   ├── Exceptions/              # Доменные исключения
│   ├── Http/
│   │   ├── Controllers/         # Admin/, Client/, Auth/
│   │   ├── Filters/             # ProductFilter, CategoryFilter...
│   │   ├── Middleware/          # Кастомные мидлвары
│   │   ├── Requests/            # Form Requests (Admin/Client/)
│   │   └── Resources/           # API Resources (JsonResource)
│   ├── Mappers/                 # Admin/, Client/ — для Inertia
│   ├── Models/                  # Eloquent модели
│   ├── Observers/               # ProductObserver, UserObserver
│   ├── Providers/               # AppServiceProvider...
│   └── Services/                # Бизнес-логика (static methods)
├── bootstrap/
├── config/                      # cdek.php, yookassa.php
├── database/
│   ├── factories/
│   └── migrations/
├── resources/
│   ├── css/app.css
│   └── js/
│       ├── app.js               # Точка входа Inertia
│       ├── Pages/               # Vue страницы (Admin/Client/Auth/)
│       ├── Layouts/             # AdminLayout, ClientLayout...
│       └── Components/          # Переиспользуемые компоненты
├── routes/
│   ├── web.php                  # Entry point
│   ├── client.php               # Клиентские маршруты
│   ├── admin.php                # Админ-маршруты
│   └── auth.php                 # Аутентификация
├── composer.json
├── package.json
├── tailwind.config.js
└── vite.config.js
```

## Конвенции

### Backend

- **Сервисы** — статические методы, транзакции `DB::beginTransaction()/commit()/rollBack()`
- **Контроллеры** — dual response: Inertia для страниц, JSON для API
- **Модели** — PHP 8 атрибуты `#[ObservedBy]`, `#[Fillable]`, `#[Hidden]`
- **Enums** — по доменам, методы `titles()`, `completed()`, `reserved()`
- **Filters** — `AbstractFilter` + авто-дискавери по имени модели
- **Mappers** — статические методы для трансформации в Inertia-массивы
- **Components** — Strategy pattern через интерфейсы

### Frontend (Vue 3)

- **Options API** — основной стиль для Pages и компонентов
- **Composition API** (`<script setup>`) — для Breeze-компонентов (Modal, Dropdown)
- **Inertia** — `<Link>` для навигации, `this.$page.props` для данных
- **Ziggy** — `route('admin.products.create')` вместо хардкода
- **Generic компоненты** — `AdminEntityIndexComponent`, `FormIndexComponent`
- **Dynamic components** — `<component :is="...">` по конфигурации
- **Tailwind CSS** — utility-first, dark mode support

## Быстрый старт

```bash
# Установка зависимостей
composer setup

# Разработка
npm run dev

# Сборка для продакшена
npm run build

# Тесты
npm run test
```

## Лицензия

MIT
