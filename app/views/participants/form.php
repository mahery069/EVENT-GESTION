<div class="card">
    <h1 class="card-title"><?= e($title) ?></h1>

    <?php if ($errors): ?>
        <div class="flash flash-error">
            <p role="alert">Veuillez corriger les erreurs suivantes :</p>
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?= e($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="post" action="<?= e($action) ?>">
        <?= \app\helpers\Csrf::field() ?>
        <div class="form-group">
            <label class="form-label" for="nom">Nom</label>
            <input type="text" id="nom" name="nom" maxlength="100" value="<?= e($participant['nom'] ?? '') ?>" required class="form-input" <?= !empty($errors['nom']) ? 'aria-describedby="error-nom" aria-invalid="true"' : '' ?>>
            <?php if (!empty($errors['nom'])): ?><small id="error-nom" class="form-error" role="alert"><?= e($errors['nom']) ?></small><?php endif; ?>
        </div>
        <div class="form-group">
            <label class="form-label" for="email">E-mail</label>
            <input type="email" id="email" name="email" value="<?= e($participant['email'] ?? '') ?>" required class="form-input" <?= !empty($errors['email']) ? 'aria-describedby="error-email" aria-invalid="true"' : '' ?>>
            <?php if (!empty($errors['email'])): ?><small id="error-email" class="form-error" role="alert"><?= e($errors['email']) ?></small><?php endif; ?>
        </div>
        <div class="form-group">
            <label class="form-label" for="telephone">Téléphone (facultatif)</label>
            <input type="tel" id="telephone" name="telephone" maxlength="30" value="<?= e($participant['telephone'] ?? '') ?>" class="form-input" <?= !empty($errors['telephone']) ? 'aria-describedby="error-telephone" aria-invalid="true"' : '' ?>>
            <?php if (!empty($errors['telephone'])): ?><small id="error-telephone" class="form-error" role="alert"><?= e($errors['telephone']) ?></small><?php endif; ?>
        </div>
        <div class="form-actions">
            <button type="submit" class="btn btn-primary btn-full">Enregistrer</button>
            <a href="/participants" class="btn btn-outline">Annuler</a>
        </div>
    </form>
</div>
