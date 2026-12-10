<?php

namespace App\Notifications;

use App\Models\ClassBooking;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewClassEnrollment extends Notification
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
        $student = $this->booking->user;

        $mail = (new MailMessage)
            ->subject('New enrollment in '.($class->title ?? 'your class'))
            ->greeting('Hello '.($notifiable->name ?? 'Instructor'))
            ->line(($student->name ?? 'A student').' has enrolled in "'.($class->title ?? 'your class').'".');

        if ($class) {
            $mail->line('Schedule: '.$class->scheduleSummary());
        }

        return $mail->line('Open your dashboard to view the updated student list.');
    }
}
