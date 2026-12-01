<?php

return [
    'new_order' => [
        'subject' => 'Nouvelle commande n° :order_id sur :shop',
        'greeting' => 'Bonjour :shop_name,',
        'body' => 'Un client vient de passer une commande contenant vos produits.',
        'order' => 'Commande n° :order_id',
        'items' => 'Vos articles',
        'total' => 'Total de vos articles : :amount MAD',
        'view_order' => 'Consultez la commande dans votre tableau de bord vendeur.',
    ],
    'payout' => [
        'approved_subject' => 'Votre paiement de :amount MAD a été approuvé',
        'paid_subject' => 'Votre paiement de :amount MAD a été payé',
        'rejected_subject' => 'Votre paiement de :amount MAD a été refusé',
        'body_approved' => 'Votre demande de paiement de :amount MAD a été approuvée et sera payée prochainement.',
        'body_paid' => 'Votre paiement de :amount MAD a été effectué. L’argent est en route.',
        'body_rejected' => 'Votre demande de paiement de :amount MAD a été refusée. Le montant est retourné sur votre solde disponible.',
        'amount' => 'Montant : :amount MAD',
    ],
    'product' => [
        'approved_subject' => 'Votre produit « :name » a été approuvé',
        'rejected_subject' => 'Votre produit « :name » a été masqué par l’administrateur',
        'body_approved' => 'Votre produit « :name » a été approuvé et est maintenant visible sur la boutique.',
        'body_rejected' => 'Votre produit « :name » a été masqué de la boutique par l’administrateur. Modifiez-le et il sera renvoyé pour approbation.',
        'view_product' => 'Consultez vos produits dans le tableau de bord vendeur.',
    ],
    'footer' => 'Ceci est un message automatique de :shop.',
    'seller_new_order' => [
        'name_times_value_value' => ':name × :qty — :total',
    ],
];
