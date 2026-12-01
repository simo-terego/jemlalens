<?php

return [
    'test' => [
        'not_configured' => 'Krayin is not configured. Set the Krayin URL in admin configuration (Marketplace > Krayin CRM Sync).',
        'no_token' => 'Krayin is not configured. Save a Sanctum token in admin configuration (Marketplace > Krayin CRM Sync).',
        'unreachable' => 'Krayin could not be reached: :error',
        'error' => 'Krayin test failed: :error',
        'invalid_token' => 'Krayin answered, but the token was rejected (401). Rotate the Sanctum token in Krayin and save the new one in admin configuration.',
        'reachable' => 'Krayin is reachable and the sync endpoint exists.',
        'endpoint_missing' => 'Krayin answered, but the sync endpoint was not found (404). Check the URL and that the MoroccoOrders package is installed in Krayin.',
        'http_error' => 'Krayin answered with HTTP :status.',
    ],
    'sync' => [
        'not_configured' => 'Krayin sync is not configured in admin settings.',
        'synced' => 'Order synced to Krayin.',
        'failed' => 'Krayin sync failed with HTTP :status.',
        'no_customer_endpoint' => 'Krayin has no standalone customer endpoint in the MoroccoOrders integration: customers sync as part of an order sync.',
    ],
];
