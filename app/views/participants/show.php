<div class="card">
    <h1 class="card-title">Fiche participant</h1>

    <?php if (isset($_GET['cree'])): ?>
        <div class="flash flash-success">
            <p role="status">Le participant a été créé.</p>
        </div>
    <?php elseif (isset($_GET['modifie'])): ?>
        <div class="flash flash-success">
            <p role="status">Le participant a été modifié.</p>
        </div>
    <?php endif; ?>

    <div class="card-header">
        <h2 class="card-title">Informations personnelles</h2>
    </div>
    <div class="event-card-info">
        <p><strong>Nom :</strong> <?= e($participant['nom']) ?></p>
        <p><strong>E-mail :</strong> <?= e($participant['email']) ?></p>
        <p><strong>Téléphone :</strong> <?= e($participant['telephone'] ?? '—') ?></p>
        <p><strong>Compte utilisateur :</strong>
            <?php if ($participant['user_id'] === null): ?>
                <span class="badge badge-warning">Non</span>
            <?php else: ?>
                <span class="badge badge-success">Oui</span>
            <?php endif; ?>
        </p>
        <p><strong>Participant depuis :</strong> <?= e($participant['date_creation']) ?></p>
    </div>

    <div class="form-actions">
        <a href="/participants/<?= (int) $participant['id'] ?>/edit" class="btn btn-secondary">Modifier</a>
        <a href="/participants/<?= (int) $participant['id'] ?>/delete" class="btn btn-danger">Supprimer</a>
        <a href="/participants" class="btn btn-outline">Retour à la liste</a>
    </div>

    <div class="card-header mt-l">
        <h2 class="card-title">Inscriptions</h2>
    </div>
    <?php if (!$participant['inscriptions']): ?>
        <div class="empty-state">
            <p>Ce participant n'a aucune inscription.</p>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th scope="col">Événement</th>
                        <th scope="col">Date</th>
                        <th scope="col">Statut</th>
                        <th scope="col">Total</th>
                        <th scope="col">Inscrit le</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($participant['inscriptions'] as $inscription): ?>
                        <tr>
                            <td><a href="/events/<?= (int) $inscription['evenement_id'] ?>"><?= e($inscription['evenement_titre']) ?></a></td>
                            <td><?= e($inscription['evenement_date']) ?></td>
                            <td><span class="badge badge-info"><?= e($inscription['statut']) ?></span></td>
                            <td><?= number_format($inscription['total'], 0, ',', ' ') ?> Ar</td>
                            <td><?= e($inscription['date_creation']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
