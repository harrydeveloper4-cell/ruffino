<?php

namespace App\Notifications;

use App\Models\PoolClass;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class InstructorAssignedToClass extends Notification
{
    use Queueable;

    public function __construct(private readonly PoolClass $poolClass)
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
            ->subject('New class assigned: '.$this->poolClass->title)
            ->greeting('Hello '.($notifiable->name ?? 'Instructor'))
            ->line('You have been assigned to run the class "'.$this->poolClass->title.'".')
            ->line('Schedule: '.$this->poolClass->scheduleSummary())
            ->line('Log in to your dashboard to view the student list and manage the class.');
    }
}
