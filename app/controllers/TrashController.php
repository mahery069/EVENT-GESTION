<?php

namespace app\controllers;

use flight\Engine;
use app\services\AuditService;
use app\services\EventService;
use app\helpers\PageRenderer;

class TrashController
{
    protected Engine $app;
    private EventService $eventService;
    
    public function __construct(Engine $app)
    {
        $this->app = $app;
        $this->eventService = new EventService($app->db());
    }
    
    /**
     * Lister les éléments supprimés (corbeille)
     */
    public function listTrashed()
    {
        $trashedEvents = $this->eventService->listTrashed();
        
        PageRenderer::render('trash/index', [
            'title' => 'Corbeille',
            'trashed_events' => $trashedEvents,
        ]);
    }
    
    /**
     * Restaurer un élément supprimé
     */
    public function restore(int $id)
    {
        $result = $this->eventService->restore($id);

        if ($result) {
            AuditService::logAction('restore', 'event', $id, ['mode' => 'corbeille']);
            $this->app->redirect('/trash');
        } else {
            $this->app->halt(500, 'Erreur lors de la restauration');
        }
    }
    
    /**
     * Supprimer définitivement un élément (purge)
     */
    public function purge(int $id)
    {
        $result = $this->eventService->forceDelete($id);
        
        if ($result['success']) {
            AuditService::logAction('purge', 'event', $id, ['mode' => 'definitive']);
            $this->app->redirect('/trash');
        } else {
            $this->app->halt(400, $result['error']);
        }
    }
}
