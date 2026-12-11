<div class="card">
    <h1 class="card-title">Tableau de bord</h1>

    <form method="GET" action="/dashboard" class="form-group">
        <div class="d-flex gap-m flex-wrap">
            <div style="flex: 1; min-width: 200px;">
                <label class="form-label">Du :</label>
                <input type="date" name="date_from" value="<?= htmlspecialchars($date_from ?? '', ENT_QUOTES, 'UTF-8') ?>" class="form-input">
            </div>
            <div style="flex: 1; min-width: 200px;">
                <label class="form-label">Au :</label>
                <input type="date" name="date_to" value="<?= htmlspecialchars($date_to ?? '', ENT_QUOTES, 'UTF-8') ?>" class="form-input">
            </div>
            <div class="d-flex align-items-end">
                <button type="submit" class="btn btn-primary">Filtrer</button>
            </div>
        </div>
    </form>

    <!-- Alertes : places restantes faibles -->
    <?php if (!empty($low_capacity_events)): ?>
    <div class="alert alert-warning mb-l" style="border-left: 4px solid var(--warning);">
        <h3 style="margin: 0 0 var(--espace-m) 0; display: flex; align-items: center; gap: var(--espace-s);">
            <span>⚠️</span> Places restantes faibles
        </h3>
        <ul style="margin: 0; padding-left: var(--espace-xl);">
            <?php foreach ($low_capacity_events as $event): ?>
            <li style="margin-bottom: var(--espace-s);">
                <strong><?= htmlspecialchars($event['titre'], ENT_QUOTES, 'UTF-8') ?></strong>
                <span class="badge badge-warning" style="margin-left: var(--espace-s);">
                    <?= (int) $event['places_restantes'] ?> places restantes
                </span>
                <span class="badge" style="background: var(--warning-bg); color: var(--warning); margin-left: var(--espace-s);">
                    <?= $event['taux_remplissage'] ?>% rempli
                </span>
                <br>
                <small class="text-muted">
                    <?= date('d/m/Y', strtotime($event['date_debut'])) ?>
                    <?= $event['lieu'] ? '· ' . htmlspecialchars($event['lieu'], ENT_QUOTES, 'UTF-8') : '' ?>
                </small>
                <a href="/events?filter=low-capacity" class="btn btn-sm btn-outline" style="margin-top: var(--espace-s);">
                    Voir tous les événements concernés
                </a>
            </li>
            <?php endforeach; ?>
        </ul>
    </div>
    <?php endif; ?>

    <!-- Alertes : inscriptions en attente depuis > 7 jours -->
    <?php if (!empty($pending_registrations_alert)): ?>
    <div class="alert alert-info mb-l" style="border-left: 4px solid var(--info);">
        <h3 style="margin: 0 0 var(--espace-m) 0; display: flex; align-items: center; gap: var(--espace-s);">
            <span>📋</span> Inscriptions en attente depuis plus de 7 jours
        </h3>
        <ul style="margin: 0; padding-left: var(--espace-xl);">
            <?php foreach ($pending_registrations_alert as $reg): ?>
            <li style="margin-bottom: var(--espace-s);">
                <strong><?= htmlspecialchars($reg['event_titre'], ENT_QUOTES, 'UTF-8') ?></strong>
                <span class="badge badge-info" style="margin-left: var(--espace-s);">
                    <?= (int) $reg['jours_attente'] ?> jours
                </span>
                <br>
                <small class="text-muted">
                    Participant : <?= htmlspecialchars($reg['participant_email'], ENT_QUOTES, 'UTF-8') ?>
                    <?= $reg['event_lieu'] ? '· ' . htmlspecialchars($reg['event_lieu'], ENT_QUOTES, 'UTF-8') : '' ?>
                    · <?= date('d/m/Y', strtotime($reg['event_date'])) ?>
                </small>
                <a href="/registrations?filter=pending&event_id=<?= (int) $reg['id'] ?>" class="btn btn-sm btn-outline" style="margin-top: var(--espace-s);">
                    Voir l'inscription
                </a>
            </li>
            <?php endforeach; ?>
        </ul>
    </div>
    <?php endif; ?>

    <div class="dashboard-grid">
        <div class="stat-card">
            <div class="stat-card-value"><?= htmlspecialchars($upcoming_events, ENT_QUOTES, 'UTF-8') ?></div>
            <div class="stat-card-label">Événements à venir</div>
        </div>
        
        <div class="stat-card">
            <div class="stat-card-value"><?= htmlspecialchars($registrations, ENT_QUOTES, 'UTF-8') ?></div>
            <div class="stat-card-label">Inscriptions</div>
        </div>
        
        <div class="stat-card">
            <div class="stat-card-value"><?= number_format($fill_rate, 1, ',', ' ') ?>%</div>
            <div class="stat-card-label">Taux de remplissage</div>
        </div>
        
        <div class="stat-card">
            <div class="stat-card-value"><?= number_format($paid_payments, 0, ',', ' ') ?></div>
            <div class="stat-card-label">Montants encaissés (Ar)</div>
        </div>
        
        <div class="stat-card">
            <div class="stat-card-value"><?= number_format($pending_payments, 0, ',', ' ') ?></div>
            <div class="stat-card-label">Montants en attente (Ar)</div>
        </div>
    </div>
    
    <div class="chart-container">
        <canvas id="registrationsChart" style="width: 100%; height: auto;"></canvas>
    </div>
</div>

<!-- Chart.js - Bibliothèque de graphiques JavaScript -->
<!-- Source : https://www.chartjs.org/ -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const canvas = document.getElementById('registrationsChart');
    const dateFrom = '<?= htmlspecialchars($date_from ?? '', ENT_QUOTES, 'UTF-8') ?>';
    const dateTo = '<?= htmlspecialchars($date_to ?? '', ENT_QUOTES, 'UTF-8') ?>';
    
    let url = '/dashboard/chart-data?type=period&period=month';
    if (dateFrom) url += '&date_from=' + encodeURIComponent(dateFrom);
    if (dateTo) url += '&date_to=' + encodeURIComponent(dateTo);
    
    fetch(url)
        .then(response => response.json())
        .then(data => {
            const labels = data.map(item => item.period);
            const values = data.map(item => item.count);
            
            new Chart(canvas, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Inscriptions',
                        data: values,
                        borderColor: '#C2185B',
                        backgroundColor: 'rgba(194, 24, 91, 0.2)',
                        tension: 0.1
                    }]
                },
                options: {
                    responsive: true,
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });
        })
        .catch(error => console.error('Erreur lors du chargement des données:', error));
});
</script>
