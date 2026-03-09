<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class MembershipExpiry7DaysReminderMail extends Mailable
{
    use Queueable, SerializesModels;
    public $user;
    public $membership;
    public $plan;
    /**
     * Create a new message instance.
     *
     * @return void
     */
   public function __construct($user, $membership, $plan)
    {
        $this->user = $user;
        $this->membership = $membership;
        $this->plan = $plan;
    }

    /**
     * Get the message envelope.
     *
     * @return \Illuminate\Mail\Mailables\Envelope
     */
   

    /**
     * Get the message content definition.
     *
     * @return \Illuminate\Mail\Mailables\Content
     */
  

    /**
     * Get the attachments for the message.
     *
     * @return array
     */
    public function build()
    {
       return $this->view('emails.membership_expiry_7days')
        ->subject('Renew Now - Your SCCHS Membership expires in 7 Days')
        ->with([
            'user' => $this->user,
            'membership' => $this->membership,
            'plan' => $this->plan,
        ]);
    }
}
