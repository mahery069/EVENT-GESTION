<?php

namespace app\controllers;

use flight\Engine;
use app\repositories\StatsRepository;
use app\helpers\PageRenderer;

class DashboardController
{
    protected Engine $app;
    private StatsRepository $statsRepository;
    
    public function __construct(Engine $app)
    {
        $this->app = $app;
        $this->statsRepository = new StatsRepository($app->db());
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
        $upcomingEvents = $this->statsRepository->countUpcomingEvents($dateFrom, $dateTo);
        $registrations = $this->statsRepository->countRegistrations($dateFrom, $dateTo);
        $fillRate = $this->statsRepository->fillRate($dateFrom, $dateTo);
        $paidPayments = $this->statsRepository->sumPaidPayments($dateFrom, $dateTo);
        $pendingPayments = $this->statsRepository->sumPendingPayments($dateFrom, $dateTo);

        // Alertes : événements avec places restantes faibles (≤20%)
        $lowCapacityEvents = $this->statsRepository->getLowCapacityEvents(20);

        // Alertes : inscriptions en attente depuis > 7 jours
        $pendingRegistrationsAlert = $this->statsRepository->getPendingRegistrationsAlert(7);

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
            'category' => $this->statsRepository->registrationsByCategory($dateFrom, $dateTo),
            default => $this->statsRepository->registrationsByPeriod($period, $dateFrom, $dateTo),
        };
        
        Flight::json($data);
    }
}
