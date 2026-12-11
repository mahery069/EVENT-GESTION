<div class="card">
    <h1 class="card-title">Paiements</h1>
    
    <div class="card-header">
        <h2 class="card-title">Inscription #<?= htmlspecialchars($registration['id'], ENT_QUOTES, 'UTF-8') ?></h2>
    </div>
    
    <div class="event-card-info">
        <p><strong>Événement :</strong> <?= htmlspecialchars($registration['event_titre'], ENT_QUOTES, 'UTF-8') ?></p>
        <p><strong>Date :</strong> <?= htmlspecialchars($registration['event_date'], ENT_QUOTES, 'UTF-8') ?></p>
        <p><strong>Statut :</strong> <span class="badge badge-info"><?= htmlspecialchars($registration['statut'], ENT_QUOTES, 'UTF-8') ?></span></p>
        <p><strong>Total :</strong> <span class="event-card-price"><?= number_format($registration['total'], 0, ',', ' ') ?> Ar</span></p>
        <p><strong>Solde restant :</strong> <span class="event-card-price"><?= number_format($remaining_balance, 0, ',', ' ') ?> Ar</span></p>
    </div>
    
    <div class="card-header mt-l">
        <h3 class="card-title">Détails de l'inscription</h3>
    </div>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th scope="col">Type de billet</th>
                    <th scope="col">Quantité</th>
                    <th scope="col">Prix unitaire</th>
                    <th scope="col">Sous-total</th>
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

    <div class="card-header mt-l">
        <h3 class="card-title">Historique des paiements</h3>
    </div>
    <?php if (empty($payments)): ?>
        <div class="empty-state">
            <p>Aucun paiement effectué</p>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th scope="col">Date</th>
                        <th scope="col">Montant</th>
                        <th scope="col">Mode</th>
                        <th scope="col">Statut</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($payments as $payment): ?>
                        <tr>
                            <td><?= htmlspecialchars($payment['date_paiement'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= number_format($payment['montant'], 0, ',', ' ') ?> Ar</td>
                            <td><?= htmlspecialchars($payment['mode'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><span class="badge badge-success"><?= htmlspecialchars($payment['statut'], ENT_QUOTES, 'UTF-8') ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
    
    <div class="form-actions mt-l">
        <?php if ($remaining_balance > 0): ?>
            <a href="/registrations/<?= htmlspecialchars($registration['id'], ENT_QUOTES, 'UTF-8') ?>/payments/create" class="btn btn-primary">Effectuer un paiement</a>
        <?php endif; ?>
        <a href="/my-registrations" class="btn btn-secondary">Retour à mes inscriptions</a>
    </div>
</div>
