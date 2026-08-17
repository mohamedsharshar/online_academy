<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\Roles;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class DashboardRedirectController extends Controller
{
    /**
     * Redirect authenticated user to the appropriate role-based dashboard.
     */
    public function __invoke(): RedirectResponse|View
    {
        $user = auth()->user();

        if ($user->hasAnyRole([Roles::SUPER_ADMIN->value, Roles::ADMIN->value])) {
            return redirect()->route('admin.dashboard');
        }

        if ($user->hasRole(Roles::TEACHER->value) || $user->teacher()->exists()) {
            return redirect()->route('teacher.dashboard');
        }

        if ($user->hasRole(Roles::STUDENT->value) || $user->student()->exists()) {
            return redirect()->route('student.dashboard');
        }

        return view('dashboard');
    }
}
