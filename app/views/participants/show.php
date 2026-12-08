<h1>Fiche participant</h1>

<?php if (isset($_GET['cree'])): ?>
    <p role="status">Le participant a été créé.</p>
<?php elseif (isset($_GET['modifie'])): ?>
    <p role="status">Le participant a été modifié.</p>
<?php endif; ?>

<dl>
    <dt>Nom</dt><dd><?= e($participant['nom']) ?></dd>
    <dt>E-mail</dt><dd><?= e($participant['email']) ?></dd>
    <dt>Téléphone</dt><dd><?= e($participant['telephone'] ?? '—') ?></dd>
    <dt>Compte utilisateur</dt><dd><?= $participant['user_id'] === null ? 'Non' : 'Oui' ?></dd>
    <dt>Participant depuis</dt><dd><?= e($participant['date_creation']) ?></dd>
</dl>

<p>
    <a href="/participants/<?= (int) $participant['id'] ?>/edit">Modifier</a>
    <a href="/participants/<?= (int) $participant['id'] ?>/delete">Supprimer</a>
    <a href="/participants">Retour à la liste</a>
</p>

<h2>Inscriptions</h2>
<?php if (!$participant['inscriptions']): ?>
    <p>Ce participant n'a aucune inscription.</p>
<?php else: ?>
    <table>
        <thead>
            <tr><th>Événement</th><th>Date</th><th>Statut</th><th>Total</th><th>Inscrit le</th></tr>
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
<?php endif; ?>
