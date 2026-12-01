<?php

return [
    'test' => [
        'not_configured' => 'Krayin n’est pas configuré. Indiquez l’URL de Krayin dans la configuration admin (Marketplace > Synchronisation Krayin CRM).',
        'no_token' => 'Krayin n’est pas configuré. Enregistrez un jeton Sanctum dans la configuration admin (Marketplace > Synchronisation Krayin CRM).',
        'unreachable' => 'Krayin est injoignable : :error',
        'error' => 'Le test Krayin a échoué : :error',
        'invalid_token' => 'Krayin a répondu, mais le jeton a été rejeté (401). Régénérez le jeton Sanctum dans Krayin et enregistrez le nouveau dans la configuration admin.',
        'reachable' => 'Krayin est joignable et le point de synchronisation existe.',
        'endpoint_missing' => 'Krayin a répondu, mais le point de synchronisation est introuvable (404). Vérifiez l’URL et que le module MoroccoOrders est installé dans Krayin.',
        'http_error' => 'Krayin a répondu avec le code HTTP :status.',
    ],
    'sync' => [
        'not_configured' => 'La synchronisation Krayin n’est pas configurée dans les réglages admin.',
        'synced' => 'Commande synchronisée vers Krayin.',
        'failed' => 'La synchronisation Krayin a échoué avec le code HTTP :status.',
        'no_customer_endpoint' => 'Krayin n’a pas de point de terminaison client autonome dans l’intégration MoroccoOrders : les clients se synchronisent avec une commande.',
    ],
];
