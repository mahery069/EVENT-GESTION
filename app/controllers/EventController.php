<?php

namespace app\controllers;

use flight\Engine;
use app\repositories\EventRepository;
use app\validators\EventValidator;

class EventController
{
    protected Engine $app;
    private EventRepository $eventRepository;
    
    public function __construct(Engine $app)
    {
        $this->app = $app;
        $this->eventRepository = new EventRepository($app->db());
    }
    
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
        
        $events = $this->eventRepository->findPaginated($filters, $page, $perPage, $sortBy, $sortOrder);
        $total = $this->eventRepository->countFiltered($filters);
        $categories = $this->eventRepository->getAllCategories();
        
        $totalPages = (int) ceil($total / $perPage);
        
        $this->app->render('events/list', [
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
        ]);
    }
    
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
    
    public function create()
    {
        $categories = $this->eventRepository->getAllCategories();
        
        $this->app->render('events/form', [
            'title' => 'Créer un événement',
            'categories' => $categories,
            'event' => null,
            'errors' => [],
        ]);
    }
    
    public function store()
    {
        $request = $this->app->request();
        $data = $request->data->getData();
        
        $validator = new EventValidator();
        $errors = $validator->validateEvent($data, $this->eventRepository);
        
        if (!empty($errors)) {
            $categories = $this->eventRepository->getAllCategories();
            
            $this->app->render('events/form', [
                'title' => 'Créer un événement',
                'categories' => $categories,
                'event' => $data,
                'errors' => $errors,
            ]);
            return;
        }
        
        $data['organizer_id'] = $_SESSION['user_id'] ?? 3;
        $eventId = $this->eventRepository->create($data);
        
        $this->app->redirect('/events/' . $eventId);
    }
    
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
            'errors' => [],
        ]);
    }
    
    public function update(int $id)
    {
        $request = $this->app->request();
        $data = $request->data->getData();
        
        $validator = new EventValidator();
        $errors = $validator->validateEvent($data, $this->eventRepository);
        
        if (!empty($errors)) {
            $categories = $this->eventRepository->getAllCategories();
            
            $this->app->render('events/form', [
                'title' => 'Modifier l\'événement',
                'categories' => $categories,
                'event' => $data,
                'errors' => $errors,
            ]);
            return;
        }
        
        $this->eventRepository->update($id, $data);
        
        $this->app->redirect('/events/' . $id);
    }
    
    public function destroy(int $id)
    {
        $this->eventRepository->softDelete($id);
        $this->app->redirect('/events');
    }
}
