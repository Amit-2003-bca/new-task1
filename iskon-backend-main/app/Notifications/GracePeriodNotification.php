<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class GracePeriodNotification extends Notification
{
    use Queueable;
     public $daysLeft;
    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct($daysLeft)
    {
      $this->daysLeft = $daysLeft;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function via($notifiable)
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return \Illuminate\Notifications\Messages\MailMessage
     */
    public function toMail($notifiable)
    {
		//dd($notifiable);
         return (new MailMessage)
            ->subject('Your Membership Plan Has Expired')
            ->greeting("Hello,")
            ->line('Your membership plan has expired.')
            ->line("You are in a grace period. You have {$this->daysLeft} day(s) left to renew.")
            ->action('Renew Now', 'https://www.scchs.co.in/') // You can give a Next.js frontend link here
            ->line('Thank you for being a member!');
    }

    /**
     * Get the array representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function toArray($notifiable)
    {
        return [
            //
        ];
    }
}
