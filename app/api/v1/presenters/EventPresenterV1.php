<?php

namespace app\api\v1\presenters;

class EventPresenterV1
{
    /**
     * Formate un événement pour l'API v1 (format plat)
     */
    public static function format(array $event): array
    {
        return [
            'id' => $event['id'],
            'titre' => $event['titre'],
            'description' => $event['description'] ?? null,
            'date_debut' => $event['date_debut'],
            'lieu' => $event['lieu'] ?? null,
            'capacite' => (int) $event['capacite'],
            'prix' => (int) $event['prix'],
            'statut' => $event['statut'],
            'category_id' => (int) $event['category_id'],
            'organizer_id' => (int) $event['organizer_id'],
        ];
    }
    
    /**
     * Formate une liste d'événements pour l'API v1 (format plat)
     */
    public static function formatCollection(array $events): array
    {
        return array_map([self::class, 'format'], $events);
    }
}
