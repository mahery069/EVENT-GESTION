<?php

namespace app\validators;

use app\repositories\EventRepository;

class EventValidator
{
    private EventRepository $eventRepository;
    
    public function __construct()
    {
        // Le repository sera injecté lors de l'appel
    }
    
    /**
     * Valide les données d'un événement
     * 
     * @param array $data Données à valider
     * @param EventRepository $eventRepository Repository pour vérifier la catégorie
     * @return array Erreurs de validation
     */
    public function validateEvent(array $data, EventRepository $eventRepository): array
    {
        $errors = [];
        
        // Titre requis
        if (empty($data['titre'])) {
            $errors['titre'] = 'Le titre est requis';
        } elseif (strlen($data['titre']) < 3) {
            $errors['titre'] = 'Le titre doit contenir au moins 3 caractères';
        }
        
        // Date future requise
        if (empty($data['date_debut'])) {
            $errors['date_debut'] = 'La date est requise';
        } elseif (strtotime($data['date_debut']) < time()) {
            $errors['date_debut'] = 'La date doit être dans le futur';
        }
        
        // Capacité positive
        if (empty($data['capacite'])) {
            $errors['capacite'] = 'La capacité est requise';
        } elseif (!is_numeric($data['capacite']) || (int) $data['capacite'] <= 0) {
            $errors['capacite'] = 'La capacité doit être un nombre positif';
        }
        
        // Prix positif ou nul
        if (!isset($data['prix']) || $data['prix'] === '') {
            $errors['prix'] = 'Le prix est requis';
        } elseif (!is_numeric($data['prix']) || (float) $data['prix'] < 0) {
            $errors['prix'] = 'Le prix doit être positif ou nul';
        }
        
        // Catégorie existante
        if (empty($data['category_id'])) {
            $errors['category_id'] = 'La catégorie est requise';
        } else {
            $categories = $eventRepository->getAllCategories();
            $categoryExists = false;
            foreach ($categories as $category) {
                if ($category['id'] == $data['category_id']) {
                    $categoryExists = true;
                    break;
                }
            }
            if (!$categoryExists) {
                $errors['category_id'] = 'La catégorie sélectionnée n\'existe pas';
            }
        }
        
        // Statut valide
        if (!empty($data['statut']) && !in_array($data['statut'], ['brouillon', 'publie', 'annule'])) {
            $errors['statut'] = 'Le statut doit être brouillon, publie ou annule';
        }
        
        return $errors;
    }
}
