<div>
    <h1>Tableau de bord</h1>
    
    <form method="GET" action="/dashboard">
        <label>
            Du :
            <input type="date" name="date_from" value="<?= htmlspecialchars($date_from ?? '', ENT_QUOTES, 'UTF-8') ?>">
        </label>
        <label>
            Au :
            <input type="date" name="date_to" value="<?= htmlspecialchars($date_to ?? '', ENT_QUOTES, 'UTF-8') ?>">
        </label>
        <button type="submit">Filtrer</button>
    </form>
    
    <div>
        <div>
            <h2>Événements à venir</h2>
            <p><?= htmlspecialchars($upcoming_events, ENT_QUOTES, 'UTF-8') ?></p>
        </div>
        
        <div>
            <h2>Inscriptions</h2>
            <p><?= htmlspecialchars($registrations, ENT_QUOTES, 'UTF-8') ?></p>
        </div>
        
        <div>
            <h2>Taux de remplissage</h2>
            <p><?= number_format($fill_rate, 1, ',', ' ') ?>%</p>
        </div>
        
        <div>
            <h2>Montants encaissés</h2>
            <p><?= number_format($paid_payments, 0, ',', ' ') ?> Ar</p>
        </div>
        
        <div>
            <h2>Montants en attente</h2>
            <p><?= number_format($pending_payments, 0, ',', ' ') ?> Ar</p>
        </div>
    </div>
    
    <div>
        <canvas id="registrationsChart"></canvas>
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
                        borderColor: 'rgb(75, 192, 192)',
                        backgroundColor: 'rgba(75, 192, 192, 0.2)',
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
