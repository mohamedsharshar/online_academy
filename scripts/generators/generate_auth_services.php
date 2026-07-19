<?php

$basePath = __DIR__ . '/../../';
$servicesPath = $basePath . 'app/Services';
$authServicesPath = $servicesPath . '/Auth';
$userServicesPath = $servicesPath . '/User';

if (!is_dir($authServicesPath)) mkdir($authServicesPath, 0755, true);
if (!is_dir($userServicesPath)) mkdir($userServicesPath, 0755, true);

// AuthService
$authServiceContent = <<<'PHP'
<?php

namespace App\Services\Auth;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Str;

class AuthService
{
    public function register(array $data): User
    {
        $data['password'] = Hash::make($data['password']);
        $data['uuid'] = (string) Str::uuid();
        
        $user = User::create($data);
        
        // Assign default role based on some logic, typically 'student'
        $user->assignRole('student');

        event(new Registered($user));

        return $user;
    }

    public function login(array $credentials, bool $remember = false): bool
    {
        if (Auth::attempt($credentials, $remember)) {
            $this->updateLoginTracking(Auth::user());
            return true;
        }

        return false;
    }

    public function logout(): void
    {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
    }

    protected function updateLoginTracking(User $user): void
    {
        $user->update([
            'last_login_at' => now(),
            'login_ip' => request()->ip(),
        ]);
    }
}
PHP;
file_put_contents("$authServicesPath/AuthService.php", $authServiceContent);

// PasswordService
$passwordServiceContent = <<<'PHP'
<?php

namespace App\Services\Auth;

use App\Models\User;
use Illuminate\Support\Facades\Hash;

class PasswordService
{
    public function changePassword(User $user, string $newPassword): void
    {
        $user->update([
            'password' => Hash::make($newPassword)
        ]);
        
        // Optional: Dispatch PasswordChanged event
    }
}
PHP;
file_put_contents("$authServicesPath/PasswordService.php", $passwordServiceContent);

// ProfileService
$profileServiceContent = <<<'PHP'
<?php

namespace App\Services\User;

use App\Models\User;

class ProfileService
{
    public function updateProfile(User $user, array $data): User
    {
        $user->update($data);
        
        // Optional: Dispatch ProfileUpdated event
        
        return $user;
    }
}
PHP;
file_put_contents("$userServicesPath/ProfileService.php", $profileServiceContent);

// AvatarService
$avatarServiceContent = <<<'PHP'
<?php

namespace App\Services\User;

use App\Models\User;
use Illuminate\Http\UploadedFile;

class AvatarService
{
    public function uploadAvatar(User $user, UploadedFile $file): User
    {
        // Store the file using MediaService or directly
        $path = $file->store('public/avatars');
        
        $user->update([
            'avatar' => str_replace('public/', 'storage/', $path)
        ]);

        return $user;
    }

    public function removeAvatar(User $user): User
    {
        $user->update(['avatar' => null]);
        // Also delete from storage
        
        return $user;
    }
}
PHP;
file_put_contents("$userServicesPath/AvatarService.php", $avatarServiceContent);

echo "Auth and User Services Generated.\n";
