<div>
    <h1>Tableau de bord</h1>
    
    <form class="dashboard-filter" method="GET" action="/dashboard">
        <label>Du
            <input type="date" name="date_from" value="<?= htmlspecialchars($date_from ?? '', ENT_QUOTES, 'UTF-8') ?>">
        </label>
        <label>Au
            <input type="date" name="date_to" value="<?= htmlspecialchars($date_to ?? '', ENT_QUOTES, 'UTF-8') ?>">
        </label>
        <button type="submit">Filtrer</button>
    </form>
    
    <div class="dashboard-grid">
        <article class="dashboard-card">
            <h2>Evenements a venir</h2>
            <p><?= (int) $upcoming_events ?></p>
        </article>
        
        <article class="dashboard-card">
            <h2>Inscriptions</h2>
            <p><?= (int) $registrations ?></p>
        </article>
        
        <article class="dashboard-card">
            <h2>Taux de remplissage</h2>
            <p><?= number_format($fill_rate, 1, ',', ' ') ?>%</p>
        </article>
        
        <article class="dashboard-card">
            <h2>Montants encaisses</h2>
            <p><?= number_format($paid_payments, 0, ',', ' ') ?> Ar</p>
        </article>
        
        <article class="dashboard-card">
            <h2>Montants en attente</h2>
            <p><?= number_format($pending_payments, 0, ',', ' ') ?> Ar</p>
        </article>
    </div>
    
    <section class="panel chart-panel" aria-labelledby="registration-chart-title">
        <h2 id="registration-chart-title">Evolution des inscriptions</h2>
        <canvas id="registrationsChart"></canvas>
    </section>
</div>

<!-- Chart.js - Bibliothèque de graphiques JavaScript -->
<!-- Source : https://www.chartjs.org/ -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const canvas = document.getElementById('registrationsChart');
    const dateFrom = <?= json_encode((string) ($date_from ?? ''), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
    const dateTo = <?= json_encode((string) ($date_to ?? ''), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
    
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
                        backgroundColor: 'rgba(194, 24, 91, 0.14)',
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
