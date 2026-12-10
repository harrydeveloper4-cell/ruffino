<?php

namespace App\Notifications;

use App\Models\ClassBooking;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ClassEnrollmentConfirmed extends Notification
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
            ->subject('Enrollment confirmed: '.($class->title ?? 'Your class'))
            ->greeting('Hello '.($notifiable->name ?? 'there'))
            ->line('Your seat in "'.($class->title ?? 'the class').'" is confirmed.');

        if ($class) {
            $mail->line('Schedule: '.$class->scheduleSummary());

            if ($class->instructor) {
                $mail->line('Instructor: '.$class->instructor->name);
            }
        }

        return $mail->line('You can view your classes any time from your student dashboard.');
    }
}
