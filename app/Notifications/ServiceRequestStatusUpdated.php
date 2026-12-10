<?php

namespace App\Notifications;

use App\Models\RequestService;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ServiceRequestStatusUpdated extends Notification
{
    use Queueable;

    public function __construct(
        private readonly RequestService $serviceRequest,
        private readonly string $statusMessage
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
            ->subject('Service request status update')
            ->greeting('Hello '.$this->serviceRequest->name)
            ->line('Your request for '.$this->serviceRequest->service->title.' is now: '.ucfirst($this->serviceRequest->status).'.')
            ->line($this->statusMessage)
            ->line('Service request #'.$this->serviceRequest->id);
    }
}
