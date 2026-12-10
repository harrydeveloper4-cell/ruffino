<?php

namespace App\Notifications;

use App\Models\PoolClass;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ClassConducted extends Notification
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
            ->subject('Class conducted: '.$this->poolClass->title)
            ->greeting('Hello '.($notifiable->name ?? 'there'))
            ->line('The class "'.$this->poolClass->title.'" has been marked as conducted by your instructor.')
            ->line('Your result and certificate will appear on your student dashboard once they are published.');
    }
}
