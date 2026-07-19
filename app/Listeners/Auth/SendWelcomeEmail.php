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