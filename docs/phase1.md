# Phase 1: Project Foundation Tasks

- `[x]` 1. Application Initialization & Tooling
  - `[x]` Install fresh Laravel 12 skeleton
  - `[x]` Install and configure Livewire v3
  - `[x]` Install and configure Tailwind CSS v4 & Vite
  - `[x]` Configure Alpine.js (comes with Livewire)

- `[x]` 2. Architecture & Folder Structure
  - `[x]` Create Clean Architecture folders (`app/Contracts`, `DTOs`, `Enums`, `Exceptions`, `Helpers`, `Repositories`, `Services`, `Traits`)
  - `[x]` Create `resources/views` folders (`components`, `layouts`, `partials`, `errors`, `landing`, `auth`, `student`, `teacher`, `admin`)

- `[x]` 3. Configuration & Global Setup
  - `[x]` Update `config/app.php` (timezone, locale)
  - `[x]` Create `app/Helpers/GlobalHelpers.php` with utilities (formatCurrency, formatDate, getInitials, etc.)
  - `[x]` Load GlobalHelpers via `composer.json`
  - `[x]` Set up localization (`lang/en`, `lang/ar`)

- `[x]` 4. Enums Setup
  - `[x]` Create Enums for Roles, Gender, Theme, Locale, Permissions, Status, NotificationTypes, MediaTypes

- `[x]` 5. Theme System & Tailwind Configuration
  - `[x]` Configure Tailwind 4 color palette and tokens in `app.css`
  - `[x]` Implement Light/Dark mode CSS variables
  - `[x]` Add RTL support variables

- `[x]` 6. Design System Component Library
  - `[x]` Button component (`<x-ui.button>`)
  - `[x]` Card component (`<x-ui.card>`)
  - `[x]` Input component (`<x-ui.input>`)
  - `[x]` Checkbox component (`<x-ui.checkbox>`)
  - `[x]` Badge component (`<x-ui.badge>`)
  - `[x]` Alert component (`<x-ui.alert>`)
  - `[x]` Spinner component (`<x-ui.spinner>`)

- `[x]` 7. Layouts & Error Pages
  - `[x]` Base App Layout (`<x-app-layout>`)
  - `[x]` Guest Layout for Authentication (`<x-guest-layout>`)
  - `[x]` Authentication Pages Scaffold (`login.blade.php`)
  - `[x]` Error Pages (`403.blade.php`, `404.blade.php`, `500.blade.php`)

- `[x]` 8. Security & Performance Setup
  - `[x]` Configure security middleware
  - `[x]` SEO component structure (`<x-seo>`)
  - `[x]` Component Kitchen Sink rendering for verification (`landing.index`)
