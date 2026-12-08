<?php

namespace app\controllers;

use flight\Engine;
use app\repositories\EventRepository;

class EventController
{
    protected Engine $app;
    private EventRepository $eventRepository;
    
    public function __construct(Engine $app)
    {
        $this->app = $app;
        $this->eventRepository = new EventRepository($app->db());
    }
    
    /**
     * Liste des événements avec pagination, recherche et filtres
     */
    public function index()
    {
        $request = $this->app->request();
        
        // Récupération et validation des paramètres
        $page = max(1, (int) $request->query->page ?? 1);
        $perPage = max(5, min(100, (int) $request->query->per_page ?? 10));
        $sortBy = $request->query->sort ?? 'date_debut';
        $sortOrder = $request->query->order ?? 'ASC';
        
        // Filtres
        $filters = [
            'search' => trim($request->query->search ?? ''),
            'category_id' => $request->query->category_id ?? '',
            'statut' => $request->query->statut ?? '',
            'date_from' => $request->query->date_from ?? '',
            'date_to' => $request->query->date_to ?? '',
        ];
        
        // Nettoyage des filtres vides
        $filters = array_filter($filters, fn($value) => $value !== '');
        
        // Récupération des données
        $events = $this->eventRepository->findPaginated($filters, $page, $perPage, $sortBy, $sortOrder);
        $total = $this->eventRepository->countFiltered($filters);
        $categories = $this->eventRepository->getAllCategories();
        
        // Calcul de la pagination
        $totalPages = (int) ceil($total / $perPage);
        
        // Données à passer à la vue
        $data = [
            'title' => 'Événements',
            'events' => $events,
            'categories' => $categories,
            'pagination' => [
                'current' => $page,
                'total' => $totalPages,
                'per_page' => $perPage,
                'total_items' => $total,
            ],
            'filters' => $filters,
            'sort' => [
                'by' => $sortBy,
                'order' => $sortOrder,
            ],
        ];
        
        $this->app->render('events/list', $data);
    }
    
    /**
     * Afficher le détail d'un événement
     * Répond 404 si l'identifiant n'existe pas
     */
    public function show(int $id)
    {
        $event = $this->eventRepository->findWithRelations($id);
        
        if (!$event) {
            $this->app->notFound();
            return;
        }
        
        $this->app->render('events/show', [
            'title' => $event['titre'],
            'event' => $event,
        ]);
    }
    
    /**
     * Afficher le formulaire de création
     */
    public function create()
    {
        $eventRepository = new EventRepository($this->app->db());
        $categories = $eventRepository->getAllCategories();
        
        $this->app->render('events/form', [
            'title' => 'Créer un événement',
            'categories' => $categories,
            'event' => null,
        ]);
    }
    
    /**
     * Enregistrer un nouvel événement
     */
    public function store()
    {
        $request = $this->app->request();
        $data = $request->data->getData();
        
        // Validation et création à implémenter
        // ...
        
        $this->app->redirect('/events');
    }
    
    /**
     * Afficher le formulaire d'édition
     */
    public function edit(int $id)
    {
        $event = $this->eventRepository->find($id);
        
        if (!$event) {
            $this->app->notFound();
            return;
        }
        
        $categories = $this->eventRepository->getAllCategories();
        
        $this->app->render('events/form', [
            'title' => 'Modifier l\'événement',
            'categories' => $categories,
            'event' => $event,
        ]);
    }
    
    /**
     * Mettre à jour un événement
     */
    public function update(int $id)
    {
        $request = $this->app->request();
        $data = $request->data->getData();
        
        // Validation et mise à jour à implémenter
        // ...
        
        $this->app->redirect('/events/' . $id);
    }
    
    /**
     * Supprimer un événement
     */
    public function destroy(int $id)
    {
        // Suppression logique à implémenter
        // ...
        
        $this->app->redirect('/events');
    }
}
