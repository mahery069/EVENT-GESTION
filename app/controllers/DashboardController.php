<?php

namespace app\controllers;

use flight\Engine;
use app\models\Stats;
use app\helpers\PageRenderer;
use Flight;

class DashboardController
{
    protected Engine $app;
    private Stats $stats;
    
    public function __construct(Engine $app)
    {
        $this->app = $app;
        $this->stats = new Stats($app->db());
    }
    
    /**
     * Afficher le tableau de bord
     */
    public function index()
    {
        $request = $this->app->request();

        $dateFrom = $request->query->date_from ?? null;
        $dateTo = $request->query->date_to ?? null;

        // Indicateurs clés
        $upcomingEvents = $this->stats->countUpcomingEvents($dateFrom, $dateTo);
        $registrations = $this->stats->countRegistrations($dateFrom, $dateTo);
        $fillRate = $this->stats->fillRate($dateFrom, $dateTo);
        $paidPayments = $this->stats->sumPaidPayments($dateFrom, $dateTo);
        $pendingPayments = $this->stats->sumPendingPayments($dateFrom, $dateTo);

        // Alertes : événements avec places restantes faibles (≤20%)
        $lowCapacityEvents = $this->stats->getLowCapacityEvents(20);

        // Alertes : inscriptions en attente depuis > 7 jours
        $pendingRegistrationsAlert = $this->stats->getPendingRegistrationsAlert(7);

        PageRenderer::render('dashboard/index', [
            'title' => 'Tableau de bord',
            'upcoming_events' => $upcomingEvents,
            'registrations' => $registrations,
            'fill_rate' => $fillRate,
            'paid_payments' => $paidPayments,
            'pending_payments' => $pendingPayments,
            'date_from' => $dateFrom,
            'date_to' => $dateTo,
            'low_capacity_events' => $lowCapacityEvents,
            'pending_registrations_alert' => $pendingRegistrationsAlert,
        ]);
    }
    
    /**
     * Données du graphique en JSON
     * Expose les inscriptions par période ou par catégorie
     */
    public function chartData()
    {
        $request = $this->app->request();
        
        $type = $request->query->type ?? 'period';
        $period = $request->query->period ?? 'month';
        $dateFrom = $request->query->date_from ?? null;
        $dateTo = $request->query->date_to ?? null;
        
        $data = match($type) {
            'category' => $this->stats->registrationsByCategory($dateFrom, $dateTo),
            default => $this->stats->registrationsByPeriod($period, $dateFrom, $dateTo),
        };
        
        Flight::json($data);
    }
}
