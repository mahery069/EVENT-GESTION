<?php

namespace app\validators;

use app\models\Event;
use PDO;

class EventValidator
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    /**
     * Valide les données d'un événement
     * Utilise la validation partagée Event::valider()
     *
     * @param array $data Données à valider
     * @return array Erreurs de validation
     */
    public function validateEvent(array $data): array
    {
        // Utiliser la validation partagée du modèle
        return Event::valider($data, $this->db);
    }
}
