<?php

namespace app\controllers;

use flight\Engine;
use app\repositories\EventRepository;
use app\services\AuditService;
use app\services\NotificationService;
use app\validators\EventValidator;
use app\helpers\PageRenderer;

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
        $event = $this->eventRepository->findWithRelations($id);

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
        $categories = $this->eventRepository->getAllCategories();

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
        $errors = $validator->validateEvent($data, $this->eventRepository);
        
        if (!empty($errors)) {
            $categories = $this->eventRepository->getAllCategories();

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
        $eventId = $this->eventRepository->create($data);
        AuditService::logAction('create', 'event', $eventId, ['fields' => array_keys($data)]);

        $this->app->redirect('/events/' . $eventId);
    }
    
    public function edit(string $id)
    {
        $id = (int) $id;
        $event = $this->eventRepository->find($id);
        
        if (!$event) {
            $this->app->notFound();
            return;
        }
        
        $categories = $this->eventRepository->getAllCategories();
        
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
        $existing = $this->eventRepository->find($id);
        if (!$existing) {
            $this->app->notFound();
            return;
        }

        $request = $this->app->request();
        $data = $request->data->getData();
        
        $validator = new EventValidator();
        $errors = $validator->validateEvent($data, $this->eventRepository);
        
        if (!empty($errors)) {
            $categories = $this->eventRepository->getAllCategories();

            PageRenderer::render('events/form', [
                'title' => 'Modifier l\'événement',
                'categories' => $categories,
                'event' => $data,
                'errors' => $errors,
                'action' => '/events/' . $id,
            ]);
            return;
        }
        
        $changedFields = [];
        foreach (['titre', 'description', 'date_debut', 'lieu', 'capacite', 'prix', 'statut', 'category_id'] as $field) {
            if ((string) ($existing[$field] ?? '') !== (string) ($data[$field] ?? '')) {
                $changedFields[] = $field;
            }
        }
        if (!$this->eventRepository->update($id, $data)) {
            $this->app->halt(409, 'L’événement n’a pas pu être modifié.');
            return;
        }

        if ($changedFields) {
            AuditService::logAction('update', 'event', $id, ['fields' => $changedFields]);
            $cancelled = ($existing['statut'] ?? '') !== 'annule' && ($data['statut'] ?? '') === 'annule';
            $message = $cancelled
                ? 'L’événement « ' . (string) $data['titre'] . ' » a été annulé.'
                : 'L’événement « ' . (string) $data['titre'] . ' » a été modifié.';
            NotificationService::notifyParticipants($id, $message);
        }

        $this->app->redirect('/events/' . $id);
    }
    
    public function destroy(string $id)
    {
        $id = (int) $id;
        $event = $this->eventRepository->find($id);
        if (!$event) {
            $this->app->notFound();
            return;
        }
        if (!$this->eventRepository->softDelete($id)) {
            $this->app->halt(409, 'L’événement n’a pas pu être supprimé.');
            return;
        }

        AuditService::logAction('delete', 'event', $id, ['mode' => 'soft_delete']);
        NotificationService::notifyParticipants(
            $id,
            'L’événement « ' . (string) $event['titre'] . ' » a été annulé.'
        );
        $this->app->redirect('/events');
    }
}
