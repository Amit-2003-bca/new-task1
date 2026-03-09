<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class CustomResetPassword extends Notification
{
    use Queueable;
    public $token;
    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct($token)
    {
         $this->token = $token;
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
        //  $resetUrl = url('http://127.0.0.1:8000/reset-password?token=' . $this->token . '&email=' . urlencode($notifiable->email));
         $resetUrl = 'http://127.0.0.1:8000/reset-password/' 
            . $this->token 
            . '?email=' 
            . urlencode($notifiable->email);
    //      $resetUrl = url(route('password.reset', [
    //     'token' => $this->token,
    //     'email' => $notifiable->email,
    // ], false));
        return (new MailMessage)->view(
            'emails.reset_password',  
            [
                'resetUrl' => $resetUrl,
                'user' => $notifiable
            ]
        )->subject('Forgot Password - ISKCON');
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
