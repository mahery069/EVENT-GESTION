<h1>Mon profil</h1>

<?php if (!empty($message)): ?>
    <p class="flash-success" role="status"><?= e($message) ?></p>
<?php endif; ?>

<div class="stack">
<section class="card" aria-labelledby="profile-heading">
    <h2 id="profile-heading">Informations personnelles</h2>
    <form method="post" action="/profile">
        <?= \app\helpers\Csrf::field() ?>
        <p class="field">
            <label for="nom">Nom</label>
            <input type="text" id="nom" name="nom" maxlength="100" value="<?= e($profile['nom'] ?? '') ?>" required>
            <?php if (!empty($profileErrors['nom'])): ?>
                <span class="field-error" role="alert"><?= e($profileErrors['nom']) ?></span>
            <?php endif; ?>
        </p>
        <p class="field">
            <label for="email">E-mail</label>
            <input type="email" id="email" name="email" value="<?= e($profile['email'] ?? '') ?>" required>
            <?php if (!empty($profileErrors['email'])): ?>
                <span class="field-error" role="alert"><?= e($profileErrors['email']) ?></span>
            <?php endif; ?>
        </p>
        <button type="submit">Enregistrer le profil</button>
    </form>
</section>

<section class="card" aria-labelledby="password-heading">
    <h2 id="password-heading">Changer le mot de passe</h2>
    <form method="post" action="/profile/password">
        <?= \app\helpers\Csrf::field() ?>
        <p class="field">
            <label for="ancien_mot_de_passe">Ancien mot de passe</label>
            <input type="password" id="ancien_mot_de_passe" name="ancien_mot_de_passe" autocomplete="current-password" required>
            <?php if (!empty($passwordErrors['ancien_mot_de_passe'])): ?>
                <span class="field-error" role="alert"><?= e($passwordErrors['ancien_mot_de_passe']) ?></span>
            <?php endif; ?>
        </p>
        <p class="field">
            <label for="mot_de_passe">Nouveau mot de passe</label>
            <input type="password" id="mot_de_passe" name="mot_de_passe" minlength="8" autocomplete="new-password" required>
            <?php if (!empty($passwordErrors['mot_de_passe'])): ?>
                <span class="field-error" role="alert"><?= e($passwordErrors['mot_de_passe']) ?></span>
            <?php endif; ?>
        </p>
        <p class="field">
            <label for="confirmation">Confirmer le nouveau mot de passe</label>
            <input type="password" id="confirmation" name="confirmation" minlength="8" autocomplete="new-password" required>
            <?php if (!empty($passwordErrors['confirmation'])): ?>
                <span class="field-error" role="alert"><?= e($passwordErrors['confirmation']) ?></span>
            <?php endif; ?>
        </p>
        <button type="submit">Changer le mot de passe</button>
    </form>
</section>
</div>
