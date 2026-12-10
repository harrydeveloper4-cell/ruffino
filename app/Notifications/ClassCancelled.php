<?php

namespace App\Notifications;

use App\Models\PoolClass;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ClassCancelled extends Notification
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
            ->subject('Class cancelled: '.$this->poolClass->title)
            ->greeting('Hello '.($notifiable->name ?? 'there'))
            ->line('The class "'.$this->poolClass->title.'" scheduled on '.$this->poolClass->scheduleSummary().' has been cancelled.')
            ->line('1 class credit has been added to your wallet. You can use it to book another class without paying.')
            ->line('You can view your credits from your student dashboard.');
    }
}
