<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Carbon\Carbon;

class TrackUserActivity
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (auth()->check()) {
            $user = auth()->user();
            $now = Carbon::now();

            if (!$user->last_login_at) {
                // First time login
                $user->current_streak = 1;
                $user->last_login_at = $now;
                $user->save();
            } else {
                $lastActivity = Carbon::parse($user->last_login_at);
                
                // Only update once per day
                if (!$lastActivity->isSameDay($now)) {
                    if ($lastActivity->isYesterday()) {
                        // User was active yesterday, increment streak
                        $user->current_streak += 1;
                    } else {
                        // User missed a day or more, reset streak
                        $user->current_streak = 1;
                    }
                    $user->last_login_at = $now;
                    $user->save();
                }
            }
        }

        return $next($request);
    }
}
