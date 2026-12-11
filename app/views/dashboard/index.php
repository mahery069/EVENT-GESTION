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
