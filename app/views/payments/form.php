<div class="card">
    <h1 class="card-title">Effectuer un paiement</h1>
    
    <div class="card-header">
        <h2 class="card-title">Inscription #<?= htmlspecialchars($registration['id'], ENT_QUOTES, 'UTF-8') ?></h2>
    </div>
    
    <div class="event-card-info">
        <p><strong>Événement :</strong> <?= htmlspecialchars($registration['event_titre'], ENT_QUOTES, 'UTF-8') ?></p>
        <p><strong>Total :</strong> <span class="event-card-price"><?= number_format($registration['total'], 0, ',', ' ') ?> Ar</span></p>
        <p><strong>Solde restant :</strong> <span class="event-card-price"><?= number_format($remaining_balance, 0, ',', ' ') ?> Ar</span></p>
    </div>
    
    <form method="POST" action="/registrations/<?= htmlspecialchars($registration['id'], ENT_QUOTES, 'UTF-8') ?>/payments">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token, ENT_QUOTES, 'UTF-8') ?>">
        
        <div class="form-group">
            <label class="form-label">Montant à payer (Ar) :</label>
            <input type="number" name="montant" value="<?= number_format($remaining_balance, 0, '', '') ?>" min="1" max="<?= number_format($remaining_balance, 0, '', '') ?>" step="100" class="form-input">
        </div>
        
        <div class="form-group">
            <label class="form-label">Mode de paiement :</label>
            <select name="mode" class="form-select">
                <option value="especes">Espèces</option>
                <option value="cheque">Chèque</option>
                <option value="virement">Virement</option>
                <option value="mobile">Mobile Money</option>
                <option value="carte">Carte bancaire</option>
            </select>
        </div>
        
        <div class="form-actions">
            <button type="submit" class="btn btn-primary btn-full">Confirmer le paiement</button>
            <a href="/registrations/<?= htmlspecialchars($registration['id'], ENT_QUOTES, 'UTF-8') ?>/payments" class="btn btn-outline">Annuler</a>
        </div>
    </form>
</div>
