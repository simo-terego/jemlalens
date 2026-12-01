<?php

return [
    'source_not_configured' => 'No verified feed source is configured for :supplier. Pass --feed-url= with a verified feed URL, or configure marketplace.suppliers.<slug>.feed_url.',
    'source_hint' => 'Supplier feeds were not verified live. Do not import from an unverified URL.',
    'feed_unreachable' => 'The :supplier feed could not be read or is not in a known product format. Nothing was imported.',
    'dry_run' => 'Dry run: :count product(s) would be imported from :supplier. Nothing was created.',
    'imported' => ':supplier import finished: :created created, :updated updated, :skipped skipped.',
    'randomize_skus' => [
        'none' => 'No product has a missing or duplicated SKU. Nothing to fix.',
        'dry_run' => 'Dry run: :count product(s) would get a fresh SKU. Nothing was changed.',
        'fixed' => 'Fresh SKU given to :count product(s).',
    ],
    'activate' => [
        'none' => 'No API-imported product is waiting for approval.',
        'dry_run' => 'Dry run: :count API-imported product(s) would be activated. Re-run with --force to activate.',
        'activated' => ':count API-imported product(s) activated.',
    ],
    'fix_all' => [
        'missing_url_keys' => ':count product(s) are missing a url_key.',
        'dry_run' => 'Dry run: nothing was changed and the flat index was not rebuilt.',
        'fixed' => 'url_key regenerated for :count product(s) and the flat index rebuilt.',
    ],
    'cleanup' => [
        'deleted' => 'Deleted :count API import log entries older than :days days. Orders and products were not touched.',
    ],
];
