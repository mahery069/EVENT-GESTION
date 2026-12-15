<?php

namespace app\controllers;

use flight\Engine;
use app\models\Event;
use app\validators\EventValidator;
use app\services\EventService;
use app\helpers\PageRenderer;

class EventController
{
    protected Engine $app;
    private Event $eventsModel;
    private EventService $eventService;
    
    public function __construct(Engine $app)
    {
        $this->app = $app;
        $db = $app->db();
        $this->eventsModel = new Event($db);
        $this->eventService = new EventService($db);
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
        
        $events = $this->eventsModel->findPaginated($filters, $page, $perPage, $sortBy, $sortOrder);
        $total = $this->eventsModel->countFiltered($filters);
        $categories = $this->eventsModel->getAllCategories();
        
        $totalPages = (int) ceil($total / $perPage);
        
        PageRenderer::render('events/list', [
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
    
    public function show(string $id)
    {
        $id = (int) $id;
        $event = $this->eventsModel->findWithRelations($id);

        if (!$event) {
            $this->app->notFound();
            return;
        }

        PageRenderer::render('events/show', [
            'title' => $event['titre'],
            'event' => $event,
            'csrf_token' => \app\helpers\Csrf::csrfToken(),
        ]);
    }
    
    public function create()
    {
        $categories = $this->eventsModel->getAllCategories();

        PageRenderer::render('events/form', [
            'title' => 'Créer un événement',
            'categories' => $categories,
            'event' => null,
            'errors' => [],
            'action' => '/events',
        ]);
    }
    
    public function store()
    {
        $request = $this->app->request();
        $data = $request->data->getData();
        
        $validator = new EventValidator();
        $errors = $validator->validateEvent($data, $this->eventsModel);
        
        if (!empty($errors)) {
            $categories = $this->eventsModel->getAllCategories();

            PageRenderer::render('events/form', [
                'title' => 'Créer un événement',
                'categories' => $categories,
                'event' => $data,
                'errors' => $errors,
                'action' => '/events',
            ]);
            return;
        }
        
        $data['organizer_id'] = $_SESSION['user_id'] ?? 3;
        $eventId = $this->eventService->createEvent($data);

        $this->app->redirect('/events/' . $eventId);
    }
    
    public function edit(string $id)
    {
        $id = (int) $id;
        $event = $this->eventsModel->find($id);
        
        if (!$event) {
            $this->app->notFound();
            return;
        }
        
        $categories = $this->eventsModel->getAllCategories();
        
        PageRenderer::render('events/form', [
            'title' => 'Modifier l\'événement',
            'categories' => $categories,
            'event' => $event,
            'errors' => [],
            'action' => '/events/' . $id,
        ]);
    }
    
    public function update(string $id)
    {
        $id = (int) $id;
        $existing = $this->eventsModel->find($id);
        if (!$existing) {
            $this->app->notFound();
            return;
        }

        $request = $this->app->request();
        $data = $request->data->getData();
        
        $validator = new EventValidator();
        $errors = $validator->validateEvent($data, $this->eventsModel);
        
        if (!empty($errors)) {
            $categories = $this->eventsModel->getAllCategories();

            PageRenderer::render('events/form', [
                'title' => 'Modifier l\'événement',
                'categories' => $categories,
                'event' => $data,
                'errors' => $errors,
                'action' => '/events/' . $id,
            ]);
            return;
        }
        
        $result = $this->eventService->updateEvent($id, $data);
        if (!$result['ok']) {
            $this->app->halt(409, 'L’événement n’a pas pu être modifié.');
            return;
        }

        $this->app->redirect('/events/' . $id);
    }
    
    public function destroy(string $id)
    {
        $id = (int) $id;
        $result = $this->eventService->deleteEvent($id);
        if (!$result['ok']) {
            $this->app->halt($result['not_found'] ? 404 : 409, $result['not_found'] ? 'Événement introuvable.' : 'L’événement n’a pas pu être supprimé.');
            return;
        }
        $this->app->redirect('/events');
    }
}
