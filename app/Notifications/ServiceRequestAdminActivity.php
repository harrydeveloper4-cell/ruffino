<?php

namespace App\Notifications;

use App\Models\RequestService;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ServiceRequestAdminActivity extends Notification
{
    use Queueable;

    public function __construct(
        private readonly RequestService $serviceRequest,
        private readonly string $message
    ) {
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
            ->subject('Service request update')
            ->greeting('Hello '.($notifiable->name ?? 'Admin'))
            ->line('Request for '.($this->serviceRequest->service->title ?? 'a service').' is now: '.ucfirst($this->serviceRequest->status).'.')
            ->line($this->message)
            ->line('Customer: '.$this->serviceRequest->name)
            ->line('Service request #'.$this->serviceRequest->id);
    }
}
