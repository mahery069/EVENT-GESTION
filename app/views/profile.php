<div class="card">
    <h1 class="card-title"><?= e(\app\helpers\Lang::t('profile.title')) ?></h1>

    <?php if (!empty($message)): ?>
        <div class="flash flash-success">
            <p role="status"><?= e($message) ?></p>
        </div>
    <?php endif; ?>

    <?php if (empty($profile['email_verified'])): ?>
        <div class="flash flash-info">
            <p role="alert">Votre adresse e-mail n'est pas encore verifiee : l'inscription a un evenement et le paiement sont bloques.</p>
            <form method="post" action="/profile/resend-verification">
                <?= \app\helpers\Csrf::field() ?>
                <button type="submit" class="btn btn-secondary">Renvoyer le lien de verification</button>
            </form>
        </div>
    <?php endif; ?>

    <?php if (!empty($profile['pending_email'])): ?>
        <div class="flash flash-info">
            <p role="status">Changement d'adresse en attente : un lien de confirmation a ete envoye a <?= e($profile['pending_email']) ?>. Votre adresse actuelle reste active jusqu'a confirmation.</p>
        </div>
    <?php endif; ?>

    <section aria-labelledby="profile-heading">
        <div class="card-header">
            <h2 id="profile-heading" class="card-title"><?= e(\app\helpers\Lang::t('profile.info')) ?></h2>
        </div>
        <form method="post" action="/profile">
            <?= \app\helpers\Csrf::field() ?>
            <div class="form-group">
                <label class="form-label" for="nom"><?= e(\app\helpers\Lang::t('profile.nom')) ?></label>
                <input type="text" id="nom" name="nom" maxlength="100" value="<?= e($profile['nom'] ?? '') ?>" required class="form-input" <?= !empty($profileErrors['nom']) ? 'aria-describedby="error-nom" aria-invalid="true"' : '' ?> autocomplete="name">
                <?php if (!empty($profileErrors['nom'])): ?>
                    <small id="error-nom" class="form-error" role="alert"><?= e($profileErrors['nom']) ?></small>
                <?php endif; ?>
            </div>
            <div class="form-group">
                <label class="form-label" for="email"><?= e(\app\helpers\Lang::t('profile.email')) ?></label>
                <input type="email" id="email" name="email" value="<?= e($profile['email'] ?? '') ?>" required class="form-input" <?= !empty($profileErrors['email']) ? 'aria-describedby="error-email" aria-invalid="true"' : '' ?> autocomplete="email">
                <?php if (!empty($profileErrors['email'])): ?>
                    <small id="error-email" class="form-error" role="alert"><?= e($profileErrors['email']) ?></small>
                <?php endif; ?>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-primary btn-full"><?= e(\app\helpers\Lang::t('profile.save')) ?></button>
            </div>
        </form>
    </section>
</div>

<div class="card mt-l">
    <section aria-labelledby="password-heading">
        <div class="card-header">
            <h2 id="password-heading" class="card-title"><?= e(\app\helpers\Lang::t('profile.password_title')) ?></h2>
        </div>
        <form method="post" action="/profile/password">
            <?= \app\helpers\Csrf::field() ?>
            <div class="form-group">
                <label class="form-label" for="ancien_mot_de_passe"><?= e(\app\helpers\Lang::t('profile.old_password')) ?></label>
                <input type="password" id="ancien_mot_de_passe" name="ancien_mot_de_passe" autocomplete="current-password" required class="form-input" <?= !empty($passwordErrors['ancien_mot_de_passe']) ? 'aria-describedby="error-ancien_mot_de_passe" aria-invalid="true"' : '' ?>>
                <?php if (!empty($passwordErrors['ancien_mot_de_passe'])): ?>
                    <small id="error-ancien_mot_de_passe" class="form-error" role="alert"><?= e($passwordErrors['ancien_mot_de_passe']) ?></small>
                <?php endif; ?>
            </div>
            <div class="form-group">
                <label class="form-label" for="mot_de_passe"><?= e(\app\helpers\Lang::t('profile.new_password')) ?></label>
                <input type="password" id="mot_de_passe" name="mot_de_passe" minlength="8" autocomplete="new-password" required class="form-input" <?= !empty($passwordErrors['mot_de_passe']) ? 'aria-describedby="error-mot_de_passe" aria-invalid="true"' : '' ?>>
                <?php if (!empty($passwordErrors['mot_de_passe'])): ?>
                    <small id="error-mot_de_passe" class="form-error" role="alert"><?= e($passwordErrors['mot_de_passe']) ?></small>
                <?php endif; ?>
            </div>
            <div class="form-group">
                <label class="form-label" for="confirmation"><?= e(\app\helpers\Lang::t('profile.confirm_password')) ?></label>
                <input type="password" id="confirmation" name="confirmation" minlength="8" autocomplete="new-password" required class="form-input" <?= !empty($passwordErrors['confirmation']) ? 'aria-describedby="error-confirmation" aria-invalid="true"' : '' ?>>
                <?php if (!empty($passwordErrors['confirmation'])): ?>
                    <small id="error-confirmation" class="form-error" role="alert"><?= e($passwordErrors['confirmation']) ?></small>
                <?php endif; ?>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-secondary"><?= e(\app\helpers\Lang::t('profile.change_password')) ?></button>
            </div>
        </form>
    </section>
</div>

<div class="card mt-l">
    <section aria-labelledby="preferences-heading">
        <div class="card-header">
            <h2 id="preferences-heading" class="card-title"><?= e(\app\helpers\Lang::t('profile.prefs_title')) ?></h2>
        </div>
        <form method="post" action="/profile/preferences">
            <?= \app\helpers\Csrf::field() ?>
            <div class="form-group">
                <label class="form-label" for="langue"><?= e(\app\helpers\Lang::t('profile.langue')) ?></label>
                <select id="langue" name="langue" class="form-input">
                    <option value="fr" <?= ($preferences['langue'] ?? 'fr') === 'fr' ? 'selected' : '' ?>>Français</option>
                    <option value="en" <?= ($preferences['langue'] ?? 'fr') === 'en' ? 'selected' : '' ?>>English</option>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label" style="display: flex; align-items: center; gap: var(--espace-s);">
                    <input type="checkbox" name="notifications" value="1" <?= ($preferences['notifications'] ?? 1) ? 'checked' : '' ?>>
                    <?= e(\app\helpers\Lang::t('profile.notifications')) ?>
                </label>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-primary"><?= e(\app\helpers\Lang::t('profile.save_prefs')) ?></button>
            </div>
        </form>
    </section>
</div>
