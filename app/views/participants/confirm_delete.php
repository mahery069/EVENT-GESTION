<div class="card">
    <h1 class="card-title">Supprimer un participant</h1>

    <?php if (!empty($error)): ?>
        <div class="flash flash-error">
            <p role="alert"><?= e($error) ?></p>
        </div>
    <?php endif; ?>

    <p>Confirmer la suppression logique de <strong><?= e($participant['nom']) ?></strong> (<?= e($participant['email']) ?>) ?</p>

    <?php if ($hasActiveRegistrations): ?>
        <div class="flash flash-error">
            <p role="alert">La suppression est impossible tant que des inscriptions ne sont pas annulées.</p>
        </div>
    <?php else: ?>
        <form method="post" action="/participants/<?= (int) $participant['id'] ?>/delete">
            <?= \app\helpers\Csrf::field() ?>
            <input type="hidden" name="confirmed" value="1">
            <div class="form-actions">
                <button type="submit" class="btn btn-danger">Confirmer la suppression</button>
                <a href="/participants/<?= (int) $participant['id'] ?>" class="btn btn-outline">Annuler</a>
            </div>
        </form>
    <?php endif; ?>
</div>
