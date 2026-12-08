<section class="auth-card">
<h1>Creer un compte</h1>

<form method="post" action="/register">
    <?= \app\helpers\Csrf::field() ?>

    <p class="field">
        <label for="nom">Nom</label>
        <input type="text" id="nom" name="nom" value="<?= e($old['nom'] ?? '') ?>" required maxlength="100">
        <?php if (isset($errors['nom'])): ?><small class="field-error" role="alert"><?= e($errors['nom']) ?></small><?php endif; ?>
    </p>
    <p class="field">
        <label for="email">E-mail</label>
        <input type="email" id="email" name="email" value="<?= e($old['email'] ?? '') ?>" required>
        <?php if (isset($errors['email'])): ?><small class="field-error" role="alert"><?= e($errors['email']) ?></small><?php endif; ?>
    </p>
    <p class="field">
        <label for="mot_de_passe">Mot de passe (8 caracteres minimum)</label>
        <input type="password" id="mot_de_passe" name="mot_de_passe" required minlength="8">
        <?php if (isset($errors['mot_de_passe'])): ?><small class="field-error" role="alert"><?= e($errors['mot_de_passe']) ?></small><?php endif; ?>
    </p>
    <p class="field">
        <label for="confirmation">Confirmer le mot de passe</label>
        <input type="password" id="confirmation" name="confirmation" required minlength="8">
        <?php if (isset($errors['confirmation'])): ?><small class="field-error" role="alert"><?= e($errors['confirmation']) ?></small><?php endif; ?>
    </p>
    <p><button class="auth-submit" type="submit">Creer mon compte</button></p>
</form>

<p class="auth-links">Deja inscrit ? <a href="/login">Se connecter</a></p>
</section>