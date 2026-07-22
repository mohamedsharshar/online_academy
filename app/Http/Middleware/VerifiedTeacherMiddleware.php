<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Enums\Roles;

class VerifiedTeacherMiddleware
{
    /**
     * Ensure the authenticated user is a verified teacher.
     * Checks: has teacher role + has a Teacher record with active status.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user || ! $user->hasRole(Roles::TEACHER->value)) {
            abort(403, 'غير مصرح لك بالوصول لهذه الصفحة.');
        }

        // Ensure the teacher profile exists and is verified/active
        $teacher = $user->teacher ?? null;

        if (! $teacher || ! $teacher->status) {
            abort(403, 'حساب المعلم الخاص بك لم يتم التحقق منه بعد.');
        }

        return $next($request);
    }
}
