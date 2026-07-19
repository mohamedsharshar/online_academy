# Phase 3: Authentication & User Management Tasks

- `[x]` **1. Database & Models**
  - `[x]` Update `users` table migration (`phone`, `bio`, `theme`, `language`, `timezone`, `last_login_at`, `login_ip`)
  - `[x]` Update `User` model (`MustVerifyEmail`, `fillable`, `casts`)
  - `[x]` Run `php artisan migrate:fresh --seed`

- `[x]` **2. Service Layer**
  - `[x]` Create `AuthService`
  - `[x]` Create `PasswordService`
  - `[x]` Create `ProfileService`
  - `[x]` Create `AvatarService`

- `[x]` **3. Events & Notifications**
  - `[x]` Create Events (`UserRegistered`, `ProfileUpdated`, `PasswordChanged`)
  - `[x]` Create Listeners (`SendWelcomeEmail`, `LogUserActivity`)
  - `[x]` Create Notifications (`WelcomeNotification`, `VerifyEmailNotification`, `ResetPasswordNotification`)

- `[x]` **4. Form Requests**
  - `[x]` Create `LoginRequest`
  - `[x]` Create `RegisterRequest`
  - `[x]` Create `UpdateProfileRequest`
  - `[x]` Create `ChangePasswordRequest`

- `[x]` **5. Livewire Components & Views**
  - `[x]` Create `layouts.auth`
  - `[x]` Create `Auth\Login`
  - `[x]` Create `Auth\Register`
  - `[x]` Create `Auth\ForgotPassword`
  - `[x]` Create `Auth\ResetPassword`
  - `[x]` Create `Profile\Settings`
  - `[x]` Create `Profile\AvatarUpload`

- `[x]` **6. Routing**
  - `[x]` Configure `routes/web.php` for Auth and Profile

- `[x]` **7. Automated Tests**
  - `[x]` Create `AuthenticationTest`
  - `[x]` Create `RegistrationTest`
  - `[x]` Create `ProfileTest`
