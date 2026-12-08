<div class="stack">
    <h1>Paiements</h1>
    
    <h2>Inscription #<?= htmlspecialchars($registration['id'], ENT_QUOTES, 'UTF-8') ?></h2>
    <p><strong>Evenement :</strong> <?= htmlspecialchars($registration['event_titre'], ENT_QUOTES, 'UTF-8') ?></p>
    <p><strong>Date :</strong> <?= htmlspecialchars($registration['event_date'], ENT_QUOTES, 'UTF-8') ?></p>
    <p><strong>Statut :</strong> <?= htmlspecialchars($registration['statut'], ENT_QUOTES, 'UTF-8') ?></p>
    <p><strong>Total :</strong> <?= number_format($registration['total'], 0, ',', ' ') ?> Ar</p>
    <p><strong>Solde restant :</strong> <?= number_format($remaining_balance, 0, ',', ' ') ?> Ar</p>
    
    <h3>Details de l'inscription</h3>
    <div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>Type de billet</th>
                <th>Quantite</th>
                <th>Prix unitaire</th>
                <th>Sous-total</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($lines as $line): ?>
                <tr>
                    <td><?= htmlspecialchars($line['type_billet'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($line['quantite'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= number_format($line['prix_unitaire'], 0, ',', ' ') ?> Ar</td>
                    <td><?= number_format($line['quantite'] * $line['prix_unitaire'], 0, ',', ' ') ?> Ar</td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    </div>
    
    <h3>Historique des paiements</h3>
    <?php if (empty($payments)): ?>
        <div class="empty-state" role="status"><strong>Aucun paiement effectue</strong></div>
    <?php else: ?>
        <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Montant</th>
                    <th>Mode</th>
                    <th>Statut</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($payments as $payment): ?>
                    <tr>
                        <td><?= htmlspecialchars($payment['date_paiement'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= number_format($payment['montant'], 0, ',', ' ') ?> Ar</td>
                        <td><?= htmlspecialchars($payment['mode'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($payment['statut'], ENT_QUOTES, 'UTF-8') ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        </div>
    <?php endif; ?>
    
    <?php if ($remaining_balance > 0): ?>
        <a class="button" href="/registrations/<?= (int) $registration['id'] ?>/payments/create">Effectuer un paiement</a>
    <?php endif; ?>
    
    <a class="button button-secondary" href="/my-registrations">Retour a mes inscriptions</a>
</div>
