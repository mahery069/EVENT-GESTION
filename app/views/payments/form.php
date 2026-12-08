<section class="card form-card">
    <h1>Effectuer un paiement</h1>
    
    <h2>Inscription #<?= htmlspecialchars($registration['id'], ENT_QUOTES, 'UTF-8') ?></h2>
    <p><strong>Evenement :</strong> <?= htmlspecialchars($registration['event_titre'], ENT_QUOTES, 'UTF-8') ?></p>
    <p><strong>Total :</strong> <?= number_format($registration['total'], 0, ',', ' ') ?> Ar</p>
    <p><strong>Solde restant :</strong> <?= number_format($remaining_balance, 0, ',', ' ') ?> Ar</p>
    
    <form method="POST" action="/registrations/<?= (int) $registration['id'] ?>/payments">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token, ENT_QUOTES, 'UTF-8') ?>">
        
        <div class="field">
            <label for="montant">Montant a payer (Ar)</label>
            <input id="montant" type="number" name="montant" value="<?= number_format($remaining_balance, 0, '', '') ?>" min="1" max="<?= number_format($remaining_balance, 0, '', '') ?>" step="100">
        </div>
        
        <div class="field">
            <label for="mode">Mode de paiement</label>
            <select id="mode" name="mode">
                <option value="especes">Especes</option>
                <option value="cheque">Cheque</option>
                <option value="virement">Virement</option>
                <option value="mobile">Mobile Money</option>
                <option value="carte">Carte bancaire</option>
            </select>
        </div>
        
        <button type="submit">Confirmer le paiement</button>
        <a class="button button-secondary" href="/registrations/<?= (int) $registration['id'] ?>/payments">Annuler</a>
    </form>
</section>
