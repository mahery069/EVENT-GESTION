<div>
    <h1>Effectuer un paiement</h1>
    
    <h2>Inscription #<?= htmlspecialchars($registration['id'], ENT_QUOTES, 'UTF-8') ?></h2>
    <p><strong>Événement :</strong> <?= htmlspecialchars($registration['event_titre'], ENT_QUOTES, 'UTF-8') ?></p>
    <p><strong>Total :</strong> <?= number_format($registration['total'], 0, ',', ' ') ?> Ar</p>
    <p><strong>Solde restant :</strong> <?= number_format($remaining_balance, 0, ',', ' ') ?> Ar</p>
    
    <form method="POST" action="/registrations/<?= htmlspecialchars($registration['id'], ENT_QUOTES, 'UTF-8') ?>/payments">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token, ENT_QUOTES, 'UTF-8') ?>">
        
        <div>
            <label>
                Montant à payer (Ar) :
                <input type="number" name="montant" value="<?= number_format($remaining_balance, 0, '', '') ?>" min="1" max="<?= number_format($remaining_balance, 0, '', '') ?>" step="100">
            </label>
        </div>
        
        <div>
            <label>
                Mode de paiement :
                <select name="mode">
                    <option value="especes">Espèces</option>
                    <option value="cheque">Chèque</option>
                    <option value="virement">Virement</option>
                    <option value="mobile">Mobile Money</option>
                    <option value="carte">Carte bancaire</option>
                </select>
            </label>
        </div>
        
        <button type="submit">Confirmer le paiement</button>
        <a href="/registrations/<?= htmlspecialchars($registration['id'], ENT_QUOTES, 'UTF-8') ?>/payments">Annuler</a>
    </form>
</div>
