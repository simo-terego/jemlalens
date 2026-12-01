<?php

return [
    'test' => [
        'not_configured' => 'لم يتم إعداد Krayin. أدخل رابط Krayin في إعدادات الإدارة (Marketplace > مزامنة Krayin CRM).',
        'no_token' => 'لم يتم إعداد Krayin. احفظ رمز Sanctum في إعدادات الإدارة (Marketplace > مزامنة Krayin CRM).',
        'unreachable' => 'تعذّر الوصول إلى Krayin: :error',
        'error' => 'فشل اختبار Krayin: :error',
        'invalid_token' => 'أجاب Krayin لكن الرمز مرفوض (401). جدّد رمز Sanctum في Krayin واحفظ الجديد في إعدادات الإدارة.',
        'reachable' => 'يمكن الوصول إلى Krayin ونقطة المزامنة موجودة.',
        'endpoint_missing' => 'أجاب Krayin لكن نقطة المزامنة غير موجودة (404). تحقق من الرابط ومن تثبيت حزمة MoroccoOrders في Krayin.',
        'http_error' => 'أجاب Krayin بالرمز HTTP :status.',
    ],
    'sync' => [
        'not_configured' => 'لم يتم إعداد مزامنة Krayin في إعدادات الإدارة.',
        'synced' => 'تمت مزامنة الطلب إلى Krayin.',
        'failed' => 'فشلت مزامنة Krayin مع الرمز HTTP :status.',
        'no_customer_endpoint' => 'لا توجد في Krayin نقطة خاصة بالزبائن ضمن تكامل MoroccoOrders: تتم مزامنة الزبائن ضمن مزامنة الطلب.',
    ],
];
