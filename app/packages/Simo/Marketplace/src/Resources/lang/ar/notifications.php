<?php

return [
    'new_order' => [
        'subject' => 'طلب جديد رقم :order_id في :shop',
        'greeting' => 'مرحباً :shop_name،',
        'body' => 'قام زبون للتو بتقديم طلب يحتوي على منتجاتك.',
        'order' => 'الطلب رقم :order_id',
        'items' => 'منتجاتك في الطلب',
        'total' => 'مجموع منتجاتك: :amount درهم',
        'view_order' => 'اطّلع على الطلب في لوحة تحكم البائع.',
    ],
    'payout' => [
        'approved_subject' => 'تمت الموافقة على دفعتك بمبلغ :amount درهم',
        'paid_subject' => 'تم دفع مبلغ :amount درهم إليك',
        'rejected_subject' => 'تم رفض دفعتك بمبلغ :amount درهم',
        'body_approved' => 'تمت الموافقة على طلب الدفع الخاص بك بمبلغ :amount درهم وسيتم دفعه قريباً.',
        'body_paid' => 'تم دفع مبلغ :amount درهم إليك. المال في طريقه إليك.',
        'body_rejected' => 'تم رفض طلب الدفع الخاص بك بمبلغ :amount درهم. وقد عاد المبلغ إلى رصيدك المتاح.',
        'amount' => 'المبلغ: :amount درهم',
    ],
    'product' => [
        'approved_subject' => 'تمت الموافقة على منتجك ":name"',
        'rejected_subject' => 'تم إخفاء منتجك ":name" من طرف الإدارة',
        'body_approved' => 'تمت الموافقة على منتجك ":name" وهو الآن ظاهر في المتجر.',
        'body_rejected' => 'تم إخفاء منتجك ":name" من المتجر من طرف الإدارة. عدّله وسيُعاد إلى الموافقة.',
        'view_product' => 'اطّلع على منتجاتك في لوحة تحكم البائع.',
    ],
    'footer' => 'هذه رسالة تلقائية من :shop.',
    'seller_new_order' => [
        'name_times_value_value' => ':name × :qty — :total',
    ],
];
