<div class="card">
    <h1 class="card-title">Nouveau mot de passe</h1>

    <?php if (isset($errors['token'])): ?>
        <div class="flash flash-error">
            <p role="alert"><?= e($errors['token']) ?></p>
        </div>
        <div style="text-align: center; margin-top: var(--espace-m);">
            <a href="/forgot-password" class="btn btn-secondary">Refaire une demande</a>
        </div>
    <?php else: ?>
        <form method="post" action="/reset-password/<?= e($token) ?>">
            <?= \app\helpers\Csrf::field() ?>
            <div class="form-group">
                <label class="form-label" for="mot_de_passe">Nouveau mot de passe (8 caractères minimum)</label>
                <input type="password" id="mot_de_passe" name="mot_de_passe" required minlength="8" autofocus class="form-input" <?= isset($errors['mot_de_passe']) ? 'aria-describedby="error-mot_de_passe" aria-invalid="true"' : '' ?> autocomplete="new-password">
                <?php if (isset($errors['mot_de_passe'])): ?><small id="error-mot_de_passe" class="form-error" role="alert"><?= e($errors['mot_de_passe']) ?></small><?php endif; ?>
            </div>
            <div class="form-group">
                <label class="form-label" for="confirmation">Confirmer</label>
                <input type="password" id="confirmation" name="confirmation" required minlength="8" class="form-input" <?= isset($errors['confirmation']) ? 'aria-describedby="error-confirmation" aria-invalid="true"' : '' ?> autocomplete="new-password">
                <?php if (isset($errors['confirmation'])): ?><small id="error-confirmation" class="form-error" role="alert"><?= e($errors['confirmation']) ?></small><?php endif; ?>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-primary btn-full">Enregistrer</button>
            </div>
        </form>
    <?php endif; ?>
</div>
