# AGENT INSTRUCTIONS FOR EDUCATIONAL PLATFORM

You must permanently enforce the following development standards for this specific workspace. Do not violate these rules in any future code generation or refactoring.

## 1. Project Philosophy
- **Enterprise & Production Ready**: Highly maintainable, modular, and scalable.
- **No Quick Solutions**: Never write spaghetti code or duplicate logic. Follow SOLID, DRY, and KISS principles.
- **Laravel Best Practices**: Strict typing (PSR-12), Dependency Injection, and Laravel Pint formatting.

## 2. Architecture & Service Layer (Clean Architecture)
- **Thin Controllers**: Controllers should only handle request routing and returning responses. No business logic inside controllers.
- **Service Layer**: ALL business operations (e.g., `PublishCourse`, `CalculateRevenue`) must live in `app/Services/`.
- **Repository Pattern**: `app/Repositories/` handle ALL database communication. No validation, UI logic, or business decisions here.
- **Form Requests**: Handle validation in `app/Http/Requests/`.
- **Policies**: Handle authorization.
- **Traits/Helpers**: Shared logic only. No SQL or business logic inside Blade views.
- **Queues & Events**: Use Jobs for heavy operations and Events for decoupled logic execution.

## 3. Project Structure
Maintain strict modular folder organization:
`app/` -> `Actions, Contracts, DTO, Enums, Events, Exceptions, Helpers, Http, Jobs, Listeners, Mail, Models, Notifications, Observers, Policies, Providers, Repositories, Rules, Services, Traits`
`resources/views/` -> `components, layouts, partials, student, teacher, admin, landing, auth`

## 4. Naming Conventions
- **Models**: Singular (`User`, `Course`).
- **Controllers**: `{Model}Controller` (`CourseController`).
- **Services**: `{Model}Service` (`CourseService`).
- **Repositories**: `{Model}Repository` (`CourseRepository`).
- **Interfaces**: `{Model}RepositoryInterface`.
- **Enums**: PascalCase for class (`CourseStatus`).

## 5. Database & Eloquent Models
- **Database**: `snake_case` plural table names. Always use foreign keys (`user_id`), indexed correctly. Include `created_at`, `updated_at`, and `uuid`.
- **Models**: Use `$fillable`, `$casts`, `$hidden`, `$appends`. Define explicit relationships, accessors, mutators, and scopes. NEVER write business logic inside Models. Do not use magic values (use Enums instead).

## 6. Livewire Rules
Every component must have: Single Responsibility, Validation, Authorization, Loading States, Empty States, Error Handling, Events, Reusable methods.

## 7. UI Design System & Tailwind Rules
- **Aesthetic**: Minimal, elegant, and professional (Apple/Stripe/Linear/Vercel styling).
- **Traits**: Glassmorphism, modern cards, soft shadows, rounded-xl corners, premium icons, excellent typography, micro animations.
- **Tailwind**: Utility classes, strict design tokens, responsive-first, Dark Mode ready.
- **Colors**: Primary: Indigo, Secondary: Cyan, Accent: Amber, Success: Emerald, Danger: Rose, Warning: Orange, Info: Blue, Neutral: Slate.

## 8. Frontend Implementation Rules
- **Blade**: Clean views using Blade Components. No duplicated HTML, no business logic, no SQL calculations.
- **Forms**: Must include Validation, Loading, Success/Error, Disabled states, Help text, and Accessibility.
- **Tables**: Must include Search, Sorting, Filtering, Pagination, Bulk Actions, Export, Empty State, Loading State.
- **File Uploads**: Validate size/MIME. Generate unique filenames. Store securely.

## 9. Security & Error Handling
- **Security**: Prevent privilege escalation, enforce CSRF, XSS, SQL Injection protection. Validate, Sanitize, Rate Limit. Route authorization must happen before execution.
- **Error Handling**: Use custom Exceptions and logging. NEVER expose server errors to user. Show user-friendly messages.

## 10. Performance & Optimization
Use eager loading (avoid N+1). Use Caching, Queues, Indexes.

## 11. Testing & Documentation
- **Tests**: Feature Tests, Unit Tests, Factories, Seeders.
- **Docs**: Architecture Notes, Folder Structure, File Explanations.
- **Comments**: Write meaningful comments. Never comment obvious code.
