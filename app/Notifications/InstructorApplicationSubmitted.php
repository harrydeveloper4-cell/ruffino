<?php

namespace App\Notifications;

use App\Models\InstructorApplication;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class InstructorApplicationSubmitted extends Notification
{
    use Queueable;

    public function __construct(private readonly InstructorApplication $application)
    {
    }

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('New instructor application')
            ->greeting('Hello '.($notifiable->name ?? 'Admin'))
            ->line(($this->application->user->name ?? 'A student').' has requested approval to become an instructor.')
            ->line('Email: '.($this->application->user->email ?? '—'))
            ->line('Review the application from the admin dashboard.');
    }
}
