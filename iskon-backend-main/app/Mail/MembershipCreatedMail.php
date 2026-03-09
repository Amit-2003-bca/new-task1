<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use App\Models\UserMembership;
use App\Models\Admin\Subscription;
use App\Models\PaymentHistory;

class MembershipCreatedMail extends Mailable
{
    use Queueable, SerializesModels;
    public $membership;
    public $plan;
    public $paymentInfo;
    public  $plainPassword;
    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(UserMembership $membership, Subscription $plan, PaymentHistory $paymentInfo, $plainPassword)
    {
        $this->membership = $membership;
        $this->plan = $plan;
        $this->paymentInfo = $paymentInfo;
        $this->plainPassword = $plainPassword;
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
        return $this->subject('Your Membership has been created successfully')
                    ->view('emails.membership_purchased');
    }
}
