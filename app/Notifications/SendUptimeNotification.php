<?php

namespace App\Notifications;

use App\Models\Monitor;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class SendUptimeNotification extends Notification
{
    use Queueable;

    public $monitor;

    /**
     * Create a new notification instance.
     */
    public function __construct(Monitor $monitor)
    {
        $this->monitor = $monitor;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {

        $isDown = $this->monitor->status === 'down';

        $subject = $isDown ? "{$this->monitor->url} is down" : "{$this->monitor->url} is back up!";

        $intro =  $isDown ? "We detected that {$this->monitor->url} is currently unreachable." : "Good news! {$this->monitor->url} has recovered and is back online.";

        $message = (new MailMessage)
            ->subject($subject)
            ->line($intro)
            ->line("Time: " . now()->toDateTimeString());
        
            if ($isDown) {
                $message->line("We'll notify you as soon as the site recovers.");
            } else {
                $message->line("Your site is now responding normally.");
            }

            return $message->line('Thank you for using our uptime monitor.');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}
