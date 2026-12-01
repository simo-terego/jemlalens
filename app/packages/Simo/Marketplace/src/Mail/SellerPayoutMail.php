<?php

namespace Simo\Marketplace\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Simo\Marketplace\Models\Payout;
use Simo\Marketplace\Models\Seller;

class SellerPayoutMail extends Mailable
{
    /**
     * Create a new message instance.
     */
    public function __construct(
        public Payout $payout,
        public Seller $seller,
        public string $status
    ) {}

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: trans('marketplace::notifications.payout.'.$this->status.'_subject', [
                'amount' => number_format((float) $this->payout->amount, 2),
            ]),
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'marketplace::emails.seller.payout',
        );
    }
}
