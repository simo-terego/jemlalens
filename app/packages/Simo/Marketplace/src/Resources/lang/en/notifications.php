<?php

return [
    'new_order' => [
        'subject' => 'New order #:order_id on :shop',
        'greeting' => 'Hello :shop_name,',
        'body' => 'A customer just placed an order containing your products.',
        'order' => 'Order #:order_id',
        'items' => 'Your items',
        'total' => 'Your items total: :amount MAD',
        'view_order' => 'View the order in your seller dashboard.',
    ],
    'payout' => [
        'approved_subject' => 'Your payout of :amount MAD was approved',
        'paid_subject' => 'Your payout of :amount MAD was paid',
        'rejected_subject' => 'Your payout of :amount MAD was rejected',
        'body_approved' => 'Your payout request of :amount MAD has been approved and will be paid soon.',
        'body_paid' => 'Your payout of :amount MAD has been paid. The money is on its way to you.',
        'body_rejected' => 'Your payout request of :amount MAD was rejected. The amount has returned to your available balance.',
        'amount' => 'Amount: :amount MAD',
    ],
    'product' => [
        'approved_subject' => 'Your product ":name" was approved',
        'rejected_subject' => 'Your product ":name" was hidden by the administrator',
        'body_approved' => 'Your product ":name" was approved and is now visible on the storefront.',
        'body_rejected' => 'Your product ":name" was hidden from the storefront by the administrator. Edit it and it will be sent back for approval.',
        'view_product' => 'View your products in the seller dashboard.',
    ],
    'footer' => 'This is an automatic message from :shop.',
    'seller_new_order' => [
        'name_times_value_value' => ':name × :qty — :total',
    ],
];
