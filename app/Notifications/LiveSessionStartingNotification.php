<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class LiveSessionStartingNotification extends Notification
{
    use Queueable;

    public $liveSession;

    /**
     * Create a new notification instance.
     */
    public function __construct($liveSession)
    {
        $this->liveSession = $liveSession;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->line('The introduction to the notification.')
            ->action('Notification Action', url('/'))
            ->line('Thank you for using our application!');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'title' => 'بث مباشر سيبدأ قريباً',
            'message' => 'البث المباشر "' . $this->liveSession->title . '" سيبدأ خلال 15 دقيقة.',
            'link' => route('student.live-sessions')
        ];
    }
}
