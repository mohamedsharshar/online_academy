<?php

$basePath = __DIR__ . '/../../';

$dirs = [
    $basePath . 'app/Events/Auth',
    $basePath . 'app/Events/User',
    $basePath . 'app/Listeners/Auth',
    $basePath . 'app/Notifications/Auth',
    $basePath . 'app/Http/Requests/Auth',
    $basePath . 'app/Http/Requests/User',
    $basePath . 'app/Livewire/Auth',
    $basePath . 'app/Livewire/Profile',
    $basePath . 'resources/views/livewire/auth',
    $basePath . 'resources/views/livewire/profile',
    $basePath . 'resources/views/layouts',
];

foreach ($dirs as $dir) {
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }
}

// 1. Events & Listeners
file_put_contents($basePath . 'app/Events/Auth/UserRegistered.php', <<<'PHP'
<?php
namespace App\Events\Auth;
use App\Models\User;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
class UserRegistered {
    use Dispatchable, InteractsWithSockets, SerializesModels;
    public function __construct(public User $user) {}
}
PHP);

file_put_contents($basePath . 'app/Events/User/ProfileUpdated.php', <<<'PHP'
<?php
namespace App\Events\User;
use App\Models\User;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
class ProfileUpdated {
    use Dispatchable, InteractsWithSockets, SerializesModels;
    public function __construct(public User $user) {}
}
PHP);

file_put_contents($basePath . 'app/Events/Auth/PasswordChanged.php', <<<'PHP'
<?php
namespace App\Events\Auth;
use App\Models\User;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
class PasswordChanged {
    use Dispatchable, InteractsWithSockets, SerializesModels;
    public function __construct(public User $user) {}
}
PHP);

file_put_contents($basePath . 'app/Listeners/Auth/SendWelcomeEmail.php', <<<'PHP'
<?php
namespace App\Listeners\Auth;
use App\Events\Auth\UserRegistered;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
class SendWelcomeEmail implements ShouldQueue {
    public function handle(UserRegistered $event): void {
        // Mail service call here
    }
}
PHP);

file_put_contents($basePath . 'app/Listeners/Auth/LogUserActivity.php', <<<'PHP'
<?php
namespace App\Listeners\Auth;
class LogUserActivity {
    public function handle($event): void {
        // Activity logging
    }
}
PHP);

// 2. Notifications
file_put_contents($basePath . 'app/Notifications/Auth/WelcomeNotification.php', <<<'PHP'
<?php
namespace App\Notifications\Auth;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
class WelcomeNotification extends Notification implements ShouldQueue {
    use Queueable;
    public function via(object $notifiable): array { return ['mail']; }
    public function toMail(object $notifiable): MailMessage {
        return (new MailMessage)
            ->subject('Welcome to our Platform!')
            ->line('Thank you for registering.');
    }
}
PHP);

file_put_contents($basePath . 'app/Notifications/Auth/VerifyEmailNotification.php', <<<'PHP'
<?php
namespace App\Notifications\Auth;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
class VerifyEmailNotification extends Notification implements ShouldQueue {
    use Queueable;
    public function via(object $notifiable): array { return ['mail']; }
    public function toMail(object $notifiable): MailMessage {
        return (new MailMessage)->subject('Verify Email Address')->line('Please verify your email.');
    }
}
PHP);

file_put_contents($basePath . 'app/Notifications/Auth/ResetPasswordNotification.php', <<<'PHP'
<?php
namespace App\Notifications\Auth;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
class ResetPasswordNotification extends Notification implements ShouldQueue {
    use Queueable;
    public function via(object $notifiable): array { return ['mail']; }
    public function toMail(object $notifiable): MailMessage {
        return (new MailMessage)->subject('Reset Password')->line('Click the button to reset your password.');
    }
}
PHP);

// 3. Form Requests
file_put_contents($basePath . 'app/Http/Requests/Auth/LoginRequest.php', <<<'PHP'
<?php
namespace App\Http\Requests\Auth;
use Illuminate\Foundation\Http\FormRequest;
class LoginRequest extends FormRequest {
    public function authorize(): bool { return true; }
    public function rules(): array {
        return [
            'email' => 'required|email',
            'password' => 'required',
        ];
    }
}
PHP);

file_put_contents($basePath . 'app/Http/Requests/Auth/RegisterRequest.php', <<<'PHP'
<?php
namespace App\Http\Requests\Auth;
use Illuminate\Foundation\Http\FormRequest;
class RegisterRequest extends FormRequest {
    public function authorize(): bool { return true; }
    public function rules(): array {
        return [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8|confirmed',
        ];
    }
}
PHP);

file_put_contents($basePath . 'app/Http/Requests/User/UpdateProfileRequest.php', <<<'PHP'
<?php
namespace App\Http\Requests\User;
use Illuminate\Foundation\Http\FormRequest;
class UpdateProfileRequest extends FormRequest {
    public function authorize(): bool { return true; }
    public function rules(): array {
        return [
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string',
            'bio' => 'nullable|string',
            'timezone' => 'required|string',
            'language' => 'required|string',
        ];
    }
}
PHP);

file_put_contents($basePath . 'app/Http/Requests/User/ChangePasswordRequest.php', <<<'PHP'
<?php
namespace App\Http\Requests\User;
use Illuminate\Foundation\Http\FormRequest;
class ChangePasswordRequest extends FormRequest {
    public function authorize(): bool { return true; }
    public function rules(): array {
        return [
            'current_password' => 'required|current_password',
            'password' => 'required|min:8|confirmed',
        ];
    }
}
PHP);

echo "Events, Notifications, and Form Requests Generated.\n";
