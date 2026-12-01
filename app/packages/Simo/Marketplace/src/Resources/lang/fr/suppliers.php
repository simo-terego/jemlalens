<?php

return [
    'source_not_configured' => 'Aucune source vérifiée n’est configurée pour :supplier. Passez --feed-url= avec une URL de flux vérifiée, ou configurez marketplace.suppliers.<slug>.feed_url.',
    'source_hint' => 'Les flux des fournisseurs n’ont pas été vérifiés en direct. N’importez pas depuis une URL non vérifiée.',
    'feed_unreachable' => 'Le flux :supplier n’a pas pu être lu ou n’est pas dans un format produit connu. Rien n’a été importé.',
    'dry_run' => 'Simulation : :count produit(s) seraient importés de :supplier. Rien n’a été créé.',
    'imported' => 'Import :supplier terminé : :created créé(s), :updated mis à jour, :skipped ignoré(s).',
    'randomize_skus' => [
        'none' => 'Aucun produit n’a de SKU manquant ou en double. Rien à corriger.',
        'dry_run' => 'Simulation : :count produit(s) recevraient un nouveau SKU. Rien n’a été modifié.',
        'fixed' => 'Nouveau SKU attribué à :count produit(s).',
    ],
    'activate' => [
        'none' => 'Aucun produit importé via l’API n’attend d’approbation.',
        'dry_run' => 'Simulation : :count produit(s) importés via l’API seraient activés. Relancez avec --force pour activer.',
        'activated' => ':count produit(s) importés via l’API activé(s).',
    ],
    'fix_all' => [
        'missing_url_keys' => ':count produit(s) n’ont pas de url_key.',
        'dry_run' => 'Simulation : rien n’a été modifié et l’index plat n’a pas été reconstruit.',
        'fixed' => 'url_key régénéré pour :count produit(s) et index plat reconstruit.',
    ],
    'cleanup' => [
        'deleted' => ':count entrée(s) du journal d’import API de plus de :days jours supprimée(s). Les commandes et produits n’ont pas été touchés.',
    ],
];
