<?php

namespace App\Notifications;

use App\Models\ClassBooking;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ResultPublished extends Notification
{
    use Queueable;

    public function __construct(private readonly ClassBooking $booking)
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
        $class = $this->booking->poolClass;

        $mail = (new MailMessage)
            ->subject('Your result has been published')
            ->greeting('Hello '.($notifiable->name ?? 'there'))
            ->line('Your result for "'.($class->title ?? 'the class').'" has been published.')
            ->line('Grade: '.$this->booking->result_grade);

        if ($this->booking->result_remarks) {
            $mail->line('Remarks: '.$this->booking->result_remarks);
        }

        return $mail->line('Log in to your student dashboard to view the full result and download your certificate.');
    }
}
