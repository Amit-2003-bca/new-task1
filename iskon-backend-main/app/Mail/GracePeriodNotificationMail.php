<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

use App\Models\PaymentHistory;
use App\Models\Admin\Subscription;
use App\Models\UserMembership;

class GracePeriodNotificationMail extends Mailable
{
    use Queueable, SerializesModels;
    public $membership, $plan;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(UserMembership $membership, Subscription $plan )
    {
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
        return $this->subject('Your Membership Has Expired - Grace Period Active')
            ->view('emails.grace_period_notification')
            ->with([
                'membership' => $this->membership,
                'plan' => $this->plan,
            ]);
    }
}
