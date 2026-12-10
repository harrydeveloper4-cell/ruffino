<?php

namespace App\Notifications;

use App\Models\InstructorApplication;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class InstructorApplicationDecision extends Notification
{
    use Queueable;

    public function __construct(
        private readonly InstructorApplication $application,
        private readonly bool $approved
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
        return $this->approved
            ? (new MailMessage)
                ->subject('Your instructor application was approved')
                ->greeting('Hello '.($notifiable->name ?? 'there'))
                ->line('Congratulations! Your request to become an instructor has been approved.')
                ->line('You now have access to the instructor dashboard.')
            : (new MailMessage)
                ->subject('Your instructor application was not approved')
                ->greeting('Hello '.($notifiable->name ?? 'there'))
                ->line('Your request to become an instructor was not approved at this time.')
                ->line('You can submit another request after your next result is published.');
    }
}
