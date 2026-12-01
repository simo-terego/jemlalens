<?php

return [
    'marketplace_zone' => [
        'code' => 'marketplace_zone',
        'title' => 'Marketplace Zone Shipping',
        'description' => 'Zone-based cash on delivery shipping across Morocco.',
        'active' => true,
        'default_rate' => '45',
        'casablanca_rate' => '20',
        'big_cities_rate' => '35',
        'north_rate' => '40',
        'class' => 'Simo\\Marketplace\\Carriers\\MarketplaceZone',
    ],
];
