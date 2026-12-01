<?php

return [
    'errors' => [
        'unauthorized' => 'Clé d’importation invalide ou manquante.',
        'too_many_requests' => 'Trop de requêtes. Veuillez patienter une minute avant de réessayer.',
    ],
    'orders' => [
        'created' => 'Commande COD importée.',
        'already_imported' => 'Cette commande a déjà été importée.',
        'unknown_sku' => 'Un ou plusieurs articles font référence à un SKU qui n’existe pas dans le catalogue.',
        'create_failed' => 'La commande n’a pas pu être créée.',
    ],
    'products' => [
        'created' => 'Produit créé, en attente de l’approbation de l’administrateur.',
        'updated' => 'Produit mis à jour.',
        'sku_exists' => 'Un produit avec ce SKU existe déjà.',
        'not_found' => 'Produit introuvable.',
        'create_failed' => 'Le produit n’a pas pu être créé.',
        'update_failed' => 'Le produit n’a pas pu être mis à jour.',
    ],
    'magic_ai' => [
        'not_configured' => 'Aucune clé de fournisseur IA n’est configurée. Ajoutez-en une dans la configuration admin (Magic AI > Fournisseurs) pour activer la traduction automatique.',
    ],
];
