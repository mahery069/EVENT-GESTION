<section class="confirm-dialog">
<h1>Supprimer un participant</h1>

<?php if (!empty($error)): ?>
    <p class="flash-error" role="alert"><?= e($error) ?></p>
<?php endif; ?>

<p>Confirmer la suppression de <strong><?= e($participant['nom']) ?></strong> (<?= e($participant['email']) ?>) ?</p>

<?php if ($hasActiveRegistrations): ?>
    <p class="flash-error" role="alert">La suppression est impossible tant que des inscriptions ne sont pas annulees.</p>
<?php else: ?>
    <form method="post" action="/participants/<?= (int) $participant['id'] ?>/delete">
        <?= \app\helpers\Csrf::field() ?>
        <input type="hidden" name="confirmed" value="1">
        <button class="button-danger" type="submit">Confirmer la suppression</button>
        <a class="button button-secondary" href="/participants/<?= (int) $participant['id'] ?>">Annuler</a>
    </form>
<?php endif; ?>
</section>
