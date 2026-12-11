<div class="card">
    <h1 class="card-title">Créer un compte</h1>

    <form method="post" action="/register">
        <?= \app\helpers\Csrf::field() ?>

        <div class="form-group">
            <label class="form-label" for="nom">Nom</label>
            <input type="text" id="nom" name="nom" value="<?= e($old['nom'] ?? '') ?>" required maxlength="100" class="form-input" <?= isset($errors['nom']) ? 'aria-describedby="error-nom" aria-invalid="true"' : '' ?>>
            <?php if (isset($errors['nom'])): ?><small id="error-nom" class="form-error" role="alert"><?= e($errors['nom']) ?></small><?php endif; ?>
        </div>
        <div class="form-group">
            <label class="form-label" for="email">E-mail</label>
            <input type="email" id="email" name="email" value="<?= e($old['email'] ?? '') ?>" required class="form-input" <?= isset($errors['email']) ? 'aria-describedby="error-email" aria-invalid="true"' : '' ?>>
            <?php if (isset($errors['email'])): ?><small id="error-email" class="form-error" role="alert"><?= e($errors['email']) ?></small><?php endif; ?>
        </div>
        <div class="form-group">
            <label class="form-label" for="mot_de_passe">Mot de passe (8 caractères minimum)</label>
            <input type="password" id="mot_de_passe" name="mot_de_passe" required minlength="8" class="form-input" <?= isset($errors['mot_de_passe']) ? 'aria-describedby="error-mot_de_passe" aria-invalid="true"' : '' ?> autocomplete="new-password">
            <?php if (isset($errors['mot_de_passe'])): ?><small id="error-mot_de_passe" class="form-error" role="alert"><?= e($errors['mot_de_passe']) ?></small><?php endif; ?>
        </div>
        <div class="form-group">
            <label class="form-label" for="confirmation">Confirmer le mot de passe</label>
            <input type="password" id="confirmation" name="confirmation" required minlength="8" class="form-input" <?= isset($errors['confirmation']) ? 'aria-describedby="error-confirmation" aria-invalid="true"' : '' ?> autocomplete="new-password">
            <?php if (isset($errors['confirmation'])): ?><small id="error-confirmation" class="form-error" role="alert"><?= e($errors['confirmation']) ?></small><?php endif; ?>
        </div>
        <div class="form-actions">
            <button type="submit" class="btn btn-primary btn-full">Créer mon compte</button>
        </div>
    </form>

    <div style="text-align: center; margin-top: var(--espace-m);">
        <p>Déjà inscrit ? <a href="/login" class="btn btn-connexion">Se connecter</a></p>
    </div>
</div>