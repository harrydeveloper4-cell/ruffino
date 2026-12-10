<?php

namespace App\Notifications;

use App\Models\RequestService;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ServiceRequestAssigned extends Notification
{
    use Queueable;

    public function __construct(private readonly RequestService $serviceRequest)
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
            ->subject('New service request assigned')
            ->greeting('Hello '.($notifiable->name ?? 'Instructor'))
            ->line('A new service request has been assigned to you.')
            ->line('Service: '.($this->serviceRequest->service->title ?? '—'))
            ->line('Customer: '.$this->serviceRequest->name)
            ->line('Contact: '.$this->serviceRequest->email.' · '.$this->serviceRequest->phone)
            ->line('Address / requirements: '.$this->serviceRequest->address)
            ->line('Please accept or reject the request from your instructor dashboard.');
    }
}
