<h1>Supprimer un participant</h1>

<?php if (!empty($error)): ?>
    <p role="alert"><?= e($error) ?></p>
<?php endif; ?>

<p>Confirmer la suppression logique de <strong><?= e($participant['nom']) ?></strong> (<?= e($participant['email']) ?>) ?</p>

<?php if ($hasActiveRegistrations): ?>
    <p role="alert">La suppression est impossible tant que des inscriptions ne sont pas annulées.</p>
<?php else: ?>
    <form method="post" action="/participants/<?= (int) $participant['id'] ?>/delete">
        <?= \app\helpers\Csrf::field() ?>
        <input type="hidden" name="confirmed" value="1">
        <button type="submit">Confirmer la suppression</button>
        <a href="/participants/<?= (int) $participant['id'] ?>">Annuler</a>
    </form>
<?php endif; ?>
