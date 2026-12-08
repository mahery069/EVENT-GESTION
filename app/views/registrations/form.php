<div>
    <h1>Inscription à l'événement</h1>
    
    <?php if (isset($event)): ?>
        <h2><?= htmlspecialchars($event['titre'], ENT_QUOTES, 'UTF-8') ?></h2>
        <p><strong>Date :</strong> <?= htmlspecialchars($event['date_debut'], ENT_QUOTES, 'UTF-8') ?></p>
        <p><strong>Prix :</strong> <?= number_format($event['prix'], 0, ',', ' ') ?> Ar</p>
        <p><strong>Places disponibles :</strong> <?= max(0, $event['capacite'] - ($event['inscrits_count'] ?? 0)) ?></p>
    <?php endif; ?>
    
    <?php if (isset($error)): ?>
        <div class="error">
            <p><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
        </div>
    <?php endif; ?>
    
    <form method="POST" action="/events/<?= htmlspecialchars($event['id'] ?? '', ENT_QUOTES, 'UTF-8') ?>/register">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token ?? '', ENT_QUOTES, 'UTF-8') ?>">
        
        <div>
            <label>
                Type de billet :
                <select name="type_billet">
                    <option value="standard">Standard</option>
                    <option value="vip">VIP</option>
                    <option value="etudiant">Étudiant</option>
                </select>
            </label>
        </div>
        
        <div>
            <label>
                Quantité :
                <input type="number" name="quantite" value="1" min="1" max="<?= htmlspecialchars($event['capacite'] ?? 1, ENT_QUOTES, 'UTF-8') ?>">
            </label>
        </div>
        
        <div>
            <p><strong>Total estimé :</strong> <span id="total">0</span> Ar</p>
        </div>
        
        <button type="submit">Confirmer l'inscription</button>
        <a href="/events/<?= htmlspecialchars($event['id'] ?? '', ENT_QUOTES, 'UTF-8') ?>">Annuler</a>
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
