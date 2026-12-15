<?php

namespace app\api\v2\presenters;

class EventPresenterV2
{
    /**
     * Formate un événement pour l'API v2
     */
    public static function format(array $event): array
    {
        return [
            'id' => $event['id'],
            'titre' => $event['titre'],
            'description' => $event['description'] ?? null,
            'date_evenement' => $event['date_debut'],
            'lieu' => $event['lieu'] ?? null,
            'capacite' => (int) $event['capacite'],
            'prix' => [
                'valeur' => (int) $event['prix'],
                'devise' => 'MGA',
            ],
            'statut' => $event['statut'],
            'category_id' => (int) $event['category_id'],
            'organizer_id' => (int) $event['organizer_id'],
        ];
    }

    /**
     * Formate une liste d'événements pour l'API v2 avec enveloppe data/meta
     */
    public static function formatCollection(array $events, int $page, int $limite, int $total): array
    {
        return [
            'data' => array_map([self::class, 'format'], $events),
            'meta' => [
                'page' => $page,
                'limite' => $limite,
                'total' => $total,
                'total_pages' => (int) ceil($total / $limite),
            ],
        ];
    }
}
