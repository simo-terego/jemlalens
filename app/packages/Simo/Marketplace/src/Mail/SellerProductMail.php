<?php

namespace Simo\Marketplace\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Simo\Marketplace\Models\Seller;
use Webkul\Product\Models\Product;

class SellerProductMail extends Mailable
{
    /**
     * Create a new message instance.
     */
    public function __construct(
        public Product $product,
        public Seller $seller,
        public string $status
    ) {}

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: trans('marketplace::notifications.product.'.$this->status.'_subject', [
                'name' => $this->product->name,
            ]),
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'marketplace::emails.seller.product',
        );
    }
}
