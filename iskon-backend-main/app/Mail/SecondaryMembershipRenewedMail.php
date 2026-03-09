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
use App\Models\User;

class SecondaryMembershipRenewedMail extends Mailable
{
    use Queueable, SerializesModels;
    public $childMembership;
     public $plan;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(UserMembership $childMembership, Subscription $plan)
    {
        $this->childMembership = $childMembership;
        $this->plan = $plan;   
    }

    /**
     * Get the message envelope.
     *
     * @return \Illuminate\Mail\Mailables\Envelope
     */
    public function envelope()
    {
        return new Envelope(
            subject: 'Secondary Membership Renewed Mail',
        );
    }

    /**
     * Get the message content definition.
     *
     * @return \Illuminate\Mail\Mailables\Content
     */
    public function build()
    {
        return $this->subject('Welcome to SCCHS.org – Membership Renew Confirmation')
                    ->view('emails.membership.renewedSecondary');
    }
}
