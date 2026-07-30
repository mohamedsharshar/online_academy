<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('app:remind-live-sessions')]
#[Description('Command description')]
class RemindLiveSessions extends Command
{
    /**
     * Execute the console command.
     */
    public function handle()
    {
        // Find sessions starting in the next 15-16 minutes
        $start = now()->addMinutes(15)->startOfMinute();
        $end = now()->addMinutes(16)->startOfMinute();

        $reminders = \App\Models\LiveSessionReminder::where('is_sent', false)
            ->whereHas('liveSession', function($query) use ($start, $end) {
                $query->whereBetween('starts_at', [$start, $end]);
            })
            ->with(['user', 'liveSession'])
            ->get();

        foreach ($reminders as $reminder) {
            // Send notification to the user
            $reminder->user->notify(new \App\Notifications\LiveSessionStartingNotification($reminder->liveSession));
            
            // Mark as sent
            $reminder->update(['is_sent' => true]);
        }
        
        $this->info("Sent {$reminders->count()} reminders.");
    }
}
