<h1>Fiche participant</h1>

<?php if (isset($_GET['cree'])): ?>
    <p class="flash-success" role="status">Le participant a ete cree.</p>
<?php elseif (isset($_GET['modifie'])): ?>
    <p class="flash-success" role="status">Le participant a ete modifie.</p>
<?php endif; ?>

<dl class="participant-details">
    <dt>Nom</dt><dd><?= e($participant['nom']) ?></dd>
    <dt>E-mail</dt><dd><?= e($participant['email']) ?></dd>
    <dt>Telephone</dt><dd><?= e($participant['telephone'] ?? '-') ?></dd>
    <dt>Compte utilisateur</dt><dd><?= $participant['user_id'] === null ? 'Non' : 'Oui' ?></dd>
    <dt>Participant depuis</dt><dd><?= e($participant['date_creation']) ?></dd>
</dl>

<p class="inline-actions">
    <a class="button" href="/participants/<?= (int) $participant['id'] ?>/edit">Modifier</a>
    <a class="button button-danger" href="/participants/<?= (int) $participant['id'] ?>/delete">Supprimer</a>
    <a class="button button-secondary" href="/participants">Retour a la liste</a>
</p>

<h2>Inscriptions</h2>
<?php if (!$participant['inscriptions']): ?>
    <div class="empty-state" role="status"><strong>Ce participant n a aucune inscription.</strong></div>
<?php else: ?>
    <div class="table-wrap">
    <table>
        <thead>
            <tr><th>Evenement</th><th>Date</th><th>Statut</th><th>Total</th><th>Inscrit le</th></tr>
        </thead>
        <tbody>
            <?php foreach ($participant['inscriptions'] as $inscription): ?>
                <tr>
                    <td><a href="/events/<?= (int) $inscription['evenement_id'] ?>"><?= e($inscription['evenement_titre']) ?></a></td>
                    <td><?= e($inscription['evenement_date']) ?></td>
                    <td><?= e($inscription['statut']) ?></td>
                    <td><?= number_format($inscription['total'], 0, ',', ' ') ?> Ar</td>
                    <td><?= e($inscription['date_creation']) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    </div>
<?php endif; ?>
