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
            $today = Carbon::today();
            $lastDate = $user->last_learning_date ? Carbon::parse($user->last_learning_date)->startOfDay() : null;

            if (!$lastDate) {
                // First time recording activity or initializing
                $user->current_streak = max(1, (int) ($user->current_streak ?? 0));
                $user->last_learning_date = $today;
                $user->save();
            } else {
                $diffInDays = (int) $lastDate->diffInDays($today);

                if ($diffInDays === 1) {
                    // User was active yesterday -> increment streak
                    $user->current_streak = max(1, (int) ($user->current_streak ?? 0) + 1);
                    $user->last_learning_date = $today;
                    $user->save();
                } elseif ($diffInDays > 1) {
                    // User missed a day or more -> reset streak to 1
                    $user->current_streak = 1;
                    $user->last_learning_date = $today;
                    $user->save();
                } else {
                    // Same day ($diffInDays === 0)
                    // If streak was 0 or uninitialized, set it to 1
                    if ((int) ($user->current_streak ?? 0) < 1) {
                        $user->current_streak = 1;
                        $user->last_learning_date = $today;
                        $user->save();
                    }
                }
            }
        }

        return $next($request);
    }
}
