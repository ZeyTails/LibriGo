<?php

namespace App\Enums;

enum OrderStatus: string
{
    case Pending = 'en_attente'; // commande enregistrée, en attente de traitement
    case AwaitingPayment = 'attente_paiement'; // paiement non confirmé (ex: physique/offline)
    case Paid = 'paye'; // paiement validé
    case Failed = 'echec'; // tentative de paiement échouée
    case Cancelled = 'annule'; // annulée par l'utilisateur ou l'admin
    case Completed = 'termine'; // commande terminée/livrée
}
