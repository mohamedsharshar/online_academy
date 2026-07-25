<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Models\User;
use App\Http\Middleware\TrackUserActivity;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;

class TrackUserActivityTest extends TestCase
{
    use RefreshDatabase;

    public function test_streak_increments_consecutively_and_resets_on_missed_day()
    {
        $user = User::factory()->create([
            'current_streak' => 0,
            'last_learning_date' => null,
        ]);

        $middleware = new TrackUserActivity();
        $request = Request::create('/', 'GET');

        // Day 1: 2026-07-01
        Carbon::setTestNow('2026-07-01 10:00:00');
        $this->actingAs($user);
        $middleware->handle($request, fn() => response('OK'));

        $user->refresh();
        $this->assertEquals(1, $user->current_streak);
        $this->assertEquals('2026-07-01', $user->last_learning_date->toDateString());

        // Day 1 (Same day visit): Should stay 1
        Carbon::setTestNow('2026-07-01 15:00:00');
        $middleware->handle($request, fn() => response('OK'));
        $user->refresh();
        $this->assertEquals(1, $user->current_streak);

        // Day 2: 2026-07-02 (Consecutive day) -> Streak becomes 2
        Carbon::setTestNow('2026-07-02 09:00:00');
        $middleware->handle($request, fn() => response('OK'));
        $user->refresh();
        $this->assertEquals(2, $user->current_streak);

        // Day 3: 2026-07-03 (Consecutive day) -> Streak becomes 3
        Carbon::setTestNow('2026-07-03 09:00:00');
        $middleware->handle($request, fn() => response('OK'));
        $user->refresh();
        $this->assertEquals(3, $user->current_streak);

        // Day 4 (2026-07-04): User MISSED this day (did not log in)

        // Day 5: 2026-07-05 (Logged in after missing 1 day) -> Streak resets to 1
        Carbon::setTestNow('2026-07-05 11:00:00');
        $middleware->handle($request, fn() => response('OK'));
        $user->refresh();
        $this->assertEquals(1, $user->current_streak);
        $this->assertEquals('2026-07-05', $user->last_learning_date->toDateString());
    }
}
