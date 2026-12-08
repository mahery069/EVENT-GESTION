<div>
    <h1>Paiements</h1>
    
    <h2>Inscription #<?= htmlspecialchars($registration['id'], ENT_QUOTES, 'UTF-8') ?></h2>
    <p><strong>Événement :</strong> <?= htmlspecialchars($registration['event_titre'], ENT_QUOTES, 'UTF-8') ?></p>
    <p><strong>Date :</strong> <?= htmlspecialchars($registration['event_date'], ENT_QUOTES, 'UTF-8') ?></p>
    <p><strong>Statut :</strong> <?= htmlspecialchars($registration['statut'], ENT_QUOTES, 'UTF-8') ?></p>
    <p><strong>Total :</strong> <?= number_format($registration['total'], 0, ',', ' ') ?> Ar</p>
    <p><strong>Solde restant :</strong> <?= number_format($remaining_balance, 0, ',', ' ') ?> Ar</p>
    
    <h3>Détails de l'inscription</h3>
    <table>
        <thead>
            <tr>
                <th>Type de billet</th>
                <th>Quantité</th>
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
    
    <h3>Historique des paiements</h3>
    <?php if (empty($payments)): ?>
        <p>Aucun paiement effectué</p>
    <?php else: ?>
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
    <?php endif; ?>
    
    <?php if ($remaining_balance > 0): ?>
        <a href="/registrations/<?= htmlspecialchars($registration['id'], ENT_QUOTES, 'UTF-8') ?>/payments/create">Effectuer un paiement</a>
    <?php endif; ?>
    
    <a href="/my-registrations">Retour à mes inscriptions</a>
</div>
