<?php

return [
    [
        'key' => 'dashboard',
        'name' => 'marketplace::menu.dashboard',
        'route' => 'admin.dashboard.index',
        'sort' => 1,
        'icon' => 'icon-dashboard',
    ], [
        'key' => 'cod_orders',
        'name' => 'marketplace::menu.cod_orders',
        'route' => 'admin.marketplace.operations.crm.index',
        'sort' => 11,
        'icon' => 'icon-phone',
    ], [
        'key' => 'dispatch',
        'name' => 'marketplace::menu.dispatch',
        'route' => 'admin.marketplace.operations.dispatch.board',
        'sort' => 12,
        'icon' => 'icon-ship',
    ], [
        'key' => 'couriers',
        'name' => 'marketplace::menu.couriers',
        'route' => 'admin.marketplace.operations.couriers.index',
        'sort' => 13,
        'icon' => 'icon-location',
    ], [
        'key' => 'cash_settlement',
        'name' => 'marketplace::menu.cash_settlement',
        'route' => 'admin.marketplace.operations.settlement.index',
        'sort' => 14,
        'icon' => 'icon-sales',
    ], [
        'key' => 'pos',
        'name' => 'marketplace::menu.pos',
        'route' => 'admin.marketplace.operations.pos.registers',
        'sort' => 15,
        'icon' => 'icon-cart',
    ], [
        'key' => 'sellers',
        'name' => 'marketplace::menu.sellers',
        'route' => 'admin.marketplace.sellers.index',
        'sort' => 16,
        'icon' => 'icon-customer',
    ], [
        'key' => 'products',
        'name' => 'marketplace::menu.products',
        'route' => 'admin.catalog.products.index',
        'sort' => 17,
        'icon' => 'icon-product',
    ], [
        'key' => 'payouts',
        'name' => 'marketplace::menu.payouts',
        'route' => 'admin.marketplace.payouts.index',
        'sort' => 18,
        'icon' => 'icon-refund',
    ], [
        'key' => 'coupons',
        'name' => 'marketplace::menu.coupons',
        'route' => 'admin.marketplace.coupons.index',
        'sort' => 19,
        'icon' => 'icon-promotion',
    ], [
        'key' => 'customers_loyalty',
        'name' => 'marketplace::menu.customers_loyalty',
        'route' => 'admin.marketplace.customers.index',
        'sort' => 20,
        'icon' => 'icon-star',
    ], [
        'key' => 'homepage_sections',
        'name' => 'marketplace::menu.homepage_sections',
        'route' => 'admin.marketplace.sections.index',
        'sort' => 21,
        'icon' => 'icon-cms',
    ], [
        'key' => 'shops',
        'name' => 'marketplace::menu.shops',
        'route' => 'shop.marketplace.shops.index',
        'sort' => 22,
        'icon' => 'icon-store',
    ], [
        'key' => 'reports',
        'name' => 'marketplace::menu.reports',
        'route' => 'admin.marketplace.reports.index',
        'sort' => 23,
        'icon' => 'icon-report',
    ], [
        'key' => 'configuration',
        'name' => 'marketplace::menu.configuration',
        'route' => 'admin.configuration.index',
        'sort' => 24,
        'icon' => 'icon-configuration',
    ],
];
