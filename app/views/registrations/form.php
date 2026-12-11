<div class="card">
    <h1 class="card-title">Inscription à l'événement</h1>
    
    <?php if (isset($event)): ?>
        <div class="card-header">
            <h2 class="card-title"><?= htmlspecialchars($event['titre'], ENT_QUOTES, 'UTF-8') ?></h2>
        </div>
        <div class="event-card-info">
            <p><strong>Date :</strong> <?= htmlspecialchars($event['date_debut'], ENT_QUOTES, 'UTF-8') ?></p>
            <p><strong>Prix :</strong> <span class="event-card-price"><?= number_format($event['prix'], 0, ',', ' ') ?> Ar</span></p>
            <p><strong>Places disponibles :</strong> <?= max(0, $event['capacite'] - ($event['inscrits_count'] ?? 0)) ?></p>
        </div>
    <?php endif; ?>
    
    <?php if (isset($error)): ?>
        <div class="flash flash-error">
            <p><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
        </div>
    <?php endif; ?>
    
    <form method="POST" action="/events/<?= htmlspecialchars($event['id'] ?? '', ENT_QUOTES, 'UTF-8') ?>/register">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token ?? '', ENT_QUOTES, 'UTF-8') ?>">
        
        <div class="form-group">
            <label class="form-label">Type de billet :</label>
            <select name="type_billet" class="form-select">
                <option value="standard">Standard</option>
                <option value="vip">VIP</option>
                <option value="etudiant">Étudiant</option>
            </select>
        </div>
        
        <div class="form-group">
            <label class="form-label">Quantité :</label>
            <input type="number" name="quantite" value="1" min="1" max="<?= htmlspecialchars($event['capacite'] ?? 1, ENT_QUOTES, 'UTF-8') ?>" class="form-input">
        </div>
        
        <div class="form-group">
            <p><strong>Total estimé :</strong> <span id="total" class="event-card-price">0</span> Ar</p>
        </div>
        
        <div class="form-actions">
            <button type="submit" class="btn btn-primary btn-full">Confirmer l'inscription</button>
            <a href="/events/<?= htmlspecialchars($event['id'] ?? '', ENT_QUOTES, 'UTF-8') ?>" class="btn btn-outline">Annuler</a>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const quantiteInput = document.querySelector('input[name="quantite"]');
    const totalSpan = document.getElementById('total');
    const prix = <?= htmlspecialchars($event['prix'] ?? 0, ENT_QUOTES, 'UTF-8') ?>;
    
    function updateTotal() {
        const quantite = parseInt(quantiteInput.value) || 0;
        const total = quantite * prix;
        totalSpan.textContent = total.toLocaleString('fr-FR');
    }
    
    quantiteInput.addEventListener('input', updateTotal);
    updateTotal();
});
</script>
