<?php

namespace app\controllers;

use flight\Engine;
use app\models\Event;

class EventControllerV1
{
    protected Engine $app;
    private Event $eventsModel;
    
    public function __construct(Engine $app)
    {
        $this->app = $app;
        $db = $app->db();
        $this->eventsModel = new Event($db);
    }
    
    /**
     * GET /api/v1/events - Liste des événements en JSON
     */
    public function index()
    {
        $request = $this->app->request();
        
        $page = max(1, (int) $request->query->page ?? 1);
        $perPage = max(5, min(100, (int) $request->query->per_page ?? 10));
        $sortBy = $request->query->sort ?? 'date_debut';
        $sortOrder = $request->query->order ?? 'ASC';
        
        $filters = [
            'search' => trim($request->query->search ?? ''),
            'category_id' => $request->query->category_id ?? '',
            'statut' => $request->query->statut ?? '',
            'date_from' => $request->query->date_from ?? '',
            'date_to' => $request->query->date_to ?? '',
        ];
        
        $filters = array_filter($filters, fn($value) => $value !== '');
        
        $events = $this->eventsModel->findPaginated($filters, $page, $perPage, $sortBy, $sortOrder);
        $total = $this->eventsModel->countFiltered($filters);
        
        $totalPages = (int) ceil($total / $perPage);
        
        $this->app->json([
            'data' => $events,
            'meta' => [
                'current_page' => $page,
                'per_page' => $perPage,
                'total_items' => $total,
                'total_pages' => $totalPages,
            ],
        ], 200);
    }
    
    /**
     * GET /api/v1/events/@id - Détail d'un événement en JSON
     */
    public function show($id)
    {
        $event = $this->eventsModel->find($id);
        
        if (!$event) {
            $this->app->json([
                'error' => 'Événement non trouvé',
            ], 404);
            return;
        }
        
        $this->app->json([
            'data' => $event,
        ], 200);
    }
}
