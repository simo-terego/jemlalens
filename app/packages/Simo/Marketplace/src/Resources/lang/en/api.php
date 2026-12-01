<?php

return [
    'errors' => [
        'unauthorized' => 'Invalid or missing import key.',
        'too_many_requests' => 'Too many requests. Please slow down and try again in a minute.',
    ],
    'orders' => [
        'created' => 'COD order imported.',
        'already_imported' => 'This order was already imported.',
        'unknown_sku' => 'One or more items reference a product SKU that does not exist in the catalog.',
        'create_failed' => 'The order could not be created.',
    ],
    'products' => [
        'created' => 'Product created and waiting for admin approval.',
        'updated' => 'Product updated.',
        'sku_exists' => 'A product with this SKU already exists.',
        'not_found' => 'Product not found.',
        'create_failed' => 'The product could not be created.',
        'update_failed' => 'The product could not be updated.',
    ],
    'magic_ai' => [
        'not_configured' => 'No AI provider key is configured. Add one in admin configuration (Magic AI > Providers) to enable automatic translation.',
    ],
];
