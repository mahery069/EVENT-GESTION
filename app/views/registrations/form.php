<section class="card form-card">
    <h1>Reservation</h1>
    
    <?php if (isset($event)): ?>
        <h2><?= e($event['titre']) ?></h2>
        <p><strong>Date :</strong> <?= e($event['date_debut']) ?></p>
        <p><strong>Prix :</strong> <?= number_format((float) $event['prix'], 0, ',', ' ') ?> Ar</p>
        <p><strong>Places disponibles :</strong> <?= max(0, (int) $event['capacite'] - (int) ($event['inscrits_count'] ?? 0)) ?></p>
    <?php endif; ?>
    
    <?php if (isset($error)): ?>
        <div class="error-state" role="alert">
            <p><?= e($error) ?></p>
        </div>
    <?php endif; ?>
    
    <form method="POST" action="/events/<?= htmlspecialchars($event['id'] ?? '', ENT_QUOTES, 'UTF-8') ?>/register">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token ?? '', ENT_QUOTES, 'UTF-8') ?>">
        
        <div class="field">
            <label for="type_billet">Type de billet</label>
            <select id="type_billet" name="type_billet">
                <option value="standard">Standard</option>
                <option value="vip">VIP</option>
                <option value="etudiant">Etudiant</option>
            </select>
        </div>
        
        <div class="field">
            <label for="quantite">Quantite</label>
            <input id="quantite" type="number" name="quantite" value="1" min="1" max="<?= (int) ($event['capacite'] ?? 1) ?>">
        </div>
        
        <div>
            <p><strong>Total estime :</strong> <span id="total">0</span> Ar</p>
        </div>
        
        <div class="form-actions">
            <button type="submit">Confirmer la reservation</button>
            <a class="button button-secondary" href="/events/<?= (int) ($event['id'] ?? 0) ?>">Annuler</a>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const quantiteInput = document.querySelector('input[name="quantite"]');
    const totalSpan = document.getElementById('total');
    const prix = <?= json_encode((float) ($event['prix'] ?? 0), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
    
    function updateTotal() {
        const quantite = parseInt(quantiteInput.value) || 0;
        const total = quantite * prix;
        totalSpan.textContent = total.toLocaleString('fr-FR');
    }
    
    quantiteInput.addEventListener('input', updateTotal);
    updateTotal();
});
</script>
</section>
