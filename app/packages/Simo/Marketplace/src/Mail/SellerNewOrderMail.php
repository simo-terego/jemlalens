<?php

namespace Simo\Marketplace\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Support\Collection;
use Simo\Marketplace\Models\Seller;
use Webkul\Sales\Models\Order;

class SellerNewOrderMail extends Mailable
{
    /**
     * Create a new message instance.
     */
    public function __construct(
        public Order $order,
        public Seller $seller,
        public Collection $items
    ) {}

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: trans('marketplace::notifications.new_order.subject', [
                'order_id' => $this->order->increment_id,
                'shop' => config('app.name'),
            ]),
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'marketplace::emails.seller.new-order',
        );
    }
}
