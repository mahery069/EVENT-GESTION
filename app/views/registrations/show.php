<div class="card">
    <div class="card-header d-flex justify-between align-items-center flex-wrap gap-m">
        <h1 class="card-title">Inscription #<?= e($registration['id']) ?></h1>
        <div class="d-flex gap-s flex-wrap">
            <?php if ($can_pay): ?>
                <a href="/registrations/<?= e($registration['id']) ?>/payments/create" class="btn btn-primary">Effectuer un paiement</a>
            <?php endif; ?>
            <?php if ($can_cancel): ?>
                <form method="post" action="/events/<?= e($registration['event_id']) ?>/cancel" class="d-inline">
                    <?= \app\helpers\Csrf::field() ?>
                    <button type="submit" class="btn btn-danger" onclick="return confirm('Annuler cette inscription ?')">Annuler l'inscription</a>
                </form>
            <?php endif; ?>
            <a href="<?= $is_organisateur_plus ? '/registrations' : '/my-registrations' ?>" class="btn btn-outline">Retour à la liste</a>
        </div>
    </div>

    <!-- Informations principales -->
    <div class="d-grid gap-l" style="grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); margin-bottom: var(--espace-xl);">
        <div class="card p-m" style="background: var(--fond); border: 1px solid var(--bordure);">
            <h3 class="fs-lg fw-bold mb-m text-primary">Événement</h3>
            <p class="fw-semibold fs-lg"><?= e($registration['event_titre']) ?></p>
            <p class="text-muted"><?= e($registration['event_lieu'] ?? 'Lieu non précisé') ?></p>
            <p class="text-muted">
                <?= date('d/m/Y à H:i', strtotime($registration['event_date'])) ?>
                <?php if (!empty($registration['category_nom'])): ?>
                    · <?= e($registration['category_nom']) ?>
                <?php endif; ?>
            </p>
        </div>

        <div class="card p-m" style="background: var(--fond); border: 1px solid var(--bordure);">
            <h3 class="fs-lg fw-bold mb-m text-primary">Participant</h3>
            <p class="fw-semibold"><?= e($registration['participant_email']) ?></p>
            <p class="text-muted">Inscrit le <?= date('d/m/Y à H:i', strtotime($registration['date_creation'])) ?></p>
        </div>

        <div class="card p-m" style="background: var(--fond); border: 1px solid var(--bordure);">
            <h3 class="fs-lg fw-bold mb-m text-primary">Statut &amp; Montants</h3>
            <div class="d-flex justify-between align-items-center mb-s">
                <span class="fs-base">Statut actuel :</span>
                <span class="badge badge-<?= $registration['statut'] === 'confirmee' ? 'success' : ($registration['statut'] === 'en_attente' ? 'warning' : 'danger') ?>">
                    <?= e(ucfirst($registration['statut'])) ?>
                </span>
            </div>
            <div class="d-flex justify-between align-items-center mb-s">
                <span>Total inscription :</span>
                <span class="fw-bold text-primary fs-lg"><?= number_format($registration['total'], 0, ',', ' ') ?> Ar</span>
            </div>
            <div class="d-flex justify-between align-items-center">
                <span>Solde restant :</span>
                <span class="fw-bold <?= $remaining_balance > 0 ? 'text-error' : 'text-success' ?> fs-lg">
                    <?= number_format($remaining_balance, 0, ',', ' ') ?> Ar
                </span>
            </div>
        </div>
    </div>

    <!-- Lignes d'inscription (types de billets) -->
    <?php if (!empty($lines)): ?>
    <div class="card mb-xl">
        <h3 class="card-title" style="font-size: 1.25rem;">Détail des billets</h3>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th scope="col">Type de billet</th>
                        <th scope="col" style="text-align: right;">Quantité</th>
                        <th scope="col" style="text-align: right;">Prix unitaire</th>
                        <th scope="col" style="text-align: right;">Sous-total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($lines as $line): ?>
                    <tr>
                        <td><?= e($line['type_billet']) ?></td>
                        <td style="text-align: right;"><?= (int) $line['quantite'] ?></td>
                        <td style="text-align: right;"><?= number_format($line['prix_unitaire'], 0, ',', ' ') ?> Ar</td>
                        <td style="text-align: right;"><?= number_format($line['quantite'] * $line['prix_unitaire'], 0, ',', ' ') ?> Ar</td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php endif; ?>

    <!-- Historique des paiements -->
    <div class="card mb-xl">
        <h3 class="card-title" style="font-size: 1.25rem;">Paiements <?= !empty($payments) ? '(' . count($payments) . ')' : '' ?></h3>

        <?php if (empty($payments)): ?>
            <p class="text-muted">Aucun paiement enregistré pour cette inscription.</p>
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
                            <td><?= date('d/m/Y à H:i', strtotime($payment['date_paiement'])) ?></td>
                            <td><?= number_format($payment['montant'], 0, ',', ' ') ?> Ar</td>
                            <td>
                                <?php
                                $modeLabels = [
                                    'especes' => 'Espèces',
                                    'mobile_money' => 'Mobile Money',
                                    'carte' => 'Carte bancaire',
                                ];
                                echo e($modeLabels[$payment['mode']] ?? $payment['mode']);
                                ?>
                            </td>
                            <td>
                                <span class="badge badge-<?= $payment['statut'] === 'valide' ? 'success' : 'danger' ?>">
                                    <?= e(ucfirst($payment['statut'])) ?>
                                </span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>

    <!-- Historique des changements de statut -->
    <div class="card">
        <h3 class="card-title" style="font-size: 1.25rem;">Historique des statuts <?= !empty($history) ? '(' . count($history) . ')' : '' ?></h3>

        <?php if (empty($history)): ?>
            <p class="text-muted">Aucun changement de statut enregistré.</p>
        <?php else: ?>
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th scope="col">Date</th>
                            <th scope="col">Ancien statut</th>
                            <th scope="col">Nouveau statut</th>
                            <th scope="col">Auteur</th>
                            <th scope="col">Motif</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($history as $entry): ?>
                        <tr>
                            <td><?= date('d/m/Y à H:i', strtotime($entry['changed_at'])) ?></td>
                            <td>
                                <span class="badge badge-<?= $entry['old_status'] === 'confirmee' ? 'success' : ($entry['old_status'] === 'en_attente' ? 'warning' : 'danger') ?>">
                                    <?= e(ucfirst($entry['old_status'])) ?>
                                </span>
                            </td>
                            <td>
                                <span class="badge badge-<?= $entry['new_status'] === 'confirmee' ? 'success' : ($entry['new_status'] === 'en_attente' ? 'warning' : 'danger') ?>">
                                    <?= e(ucfirst($entry['new_status'])) ?>
                                </span>
                            </td>
                            <td>
                                <?php if ($entry['user_nom']): ?>
                                    <?= e($entry['user_nom']) ?>
                                    <br><small class="text-muted"><?= e($entry['user_email']) ?></small>
                                <?php else: ?>
                                    <span class="text-muted">Système (automatique)</span>
                                <?php endif; ?>
                            </td>
                            <td><?= e($entry['reason'] ?? '-') ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>