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

class MembershipPurchasedMail extends Mailable
{
    use Queueable, SerializesModels;

        public $membership;
        public $plan;
        public $paymentInfo;
    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(UserMembership $membership, Subscription $plan ,PaymentHistory $paymentInfo)
    {
        $this->membership = $membership;
        $this->plan = $plan;    
        $this->paymentInfo = $paymentInfo;   
    }

    /**
     * Get the message envelope.
     *
     * @return \Illuminate\Mail\Mailables\Envelope
     */
    // public function envelope()
    // {
    //     return new Envelope(
    //         subject: 'Membership Purchased Mail',
    //     );
    // }

    /**
     * Get the message content definition.
     *
     * @return \Illuminate\Mail\Mailables\Content
     */
    // public function content()
    // {
    //     return new Content(
    //         view: 'view.name',
    //     );
    // }

    /**
     * Get the attachments for the message.
     *
     * @return array
     */
    // public function attachments()
    // {
    //     return [];
    // }

    public function build()
    {
        return $this->subject('Welcome to SCCHS!')
                    ->view('emails.membership_purchased');
    }
}
