<div class="card">
    <h1 class="card-title">Mon profil</h1>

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
            <h2 id="profile-heading" class="card-title">Informations personnelles</h2>
        </div>
        <form method="post" action="/profile">
            <?= \app\helpers\Csrf::field() ?>
            <div class="form-group">
                <label class="form-label" for="nom">Nom</label>
                <input type="text" id="nom" name="nom" maxlength="100" value="<?= e($profile['nom'] ?? '') ?>" required class="form-input" <?= !empty($profileErrors['nom']) ? 'aria-describedby="error-nom" aria-invalid="true"' : '' ?> autocomplete="name">
                <?php if (!empty($profileErrors['nom'])): ?>
                    <small id="error-nom" class="form-error" role="alert"><?= e($profileErrors['nom']) ?></small>
                <?php endif; ?>
            </div>
            <div class="form-group">
                <label class="form-label" for="email">E-mail</label>
                <input type="email" id="email" name="email" value="<?= e($profile['email'] ?? '') ?>" required class="form-input" <?= !empty($profileErrors['email']) ? 'aria-describedby="error-email" aria-invalid="true"' : '' ?> autocomplete="email">
                <?php if (!empty($profileErrors['email'])): ?>
                    <small id="error-email" class="form-error" role="alert"><?= e($profileErrors['email']) ?></small>
                <?php endif; ?>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-primary btn-full">Enregistrer le profil</button>
            </div>
        </form>
    </section>
</div>

<div class="card mt-l">
    <section aria-labelledby="password-heading">
        <div class="card-header">
            <h2 id="password-heading" class="card-title">Changer le mot de passe</h2>
        </div>
        <form method="post" action="/profile/password">
            <?= \app\helpers\Csrf::field() ?>
            <div class="form-group">
                <label class="form-label" for="ancien_mot_de_passe">Ancien mot de passe</label>
                <input type="password" id="ancien_mot_de_passe" name="ancien_mot_de_passe" autocomplete="current-password" required class="form-input" <?= !empty($passwordErrors['ancien_mot_de_passe']) ? 'aria-describedby="error-ancien_mot_de_passe" aria-invalid="true"' : '' ?>>
                <?php if (!empty($passwordErrors['ancien_mot_de_passe'])): ?>
                    <small id="error-ancien_mot_de_passe" class="form-error" role="alert"><?= e($passwordErrors['ancien_mot_de_passe']) ?></small>
                <?php endif; ?>
            </div>
            <div class="form-group">
                <label class="form-label" for="mot_de_passe">Nouveau mot de passe</label>
                <input type="password" id="mot_de_passe" name="mot_de_passe" minlength="8" autocomplete="new-password" required class="form-input" <?= !empty($passwordErrors['mot_de_passe']) ? 'aria-describedby="error-mot_de_passe" aria-invalid="true"' : '' ?>>
                <?php if (!empty($passwordErrors['mot_de_passe'])): ?>
                    <small id="error-mot_de_passe" class="form-error" role="alert"><?= e($passwordErrors['mot_de_passe']) ?></small>
                <?php endif; ?>
            </div>
            <div class="form-group">
                <label class="form-label" for="confirmation">Confirmer le nouveau mot de passe</label>
                <input type="password" id="confirmation" name="confirmation" minlength="8" autocomplete="new-password" required class="form-input" <?= !empty($passwordErrors['confirmation']) ? 'aria-describedby="error-confirmation" aria-invalid="true"' : '' ?>>
                <?php if (!empty($passwordErrors['confirmation'])): ?>
                    <small id="error-confirmation" class="form-error" role="alert"><?= e($passwordErrors['confirmation']) ?></small>
                <?php endif; ?>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-secondary">Changer le mot de passe</button>
            </div>
        </form>
    </section>
</div>
