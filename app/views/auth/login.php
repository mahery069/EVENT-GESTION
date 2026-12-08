<section class="auth-card">
<h1>Connexion</h1>

<?php if (!empty($info)): ?>
    <p class="flash-success" role="status"><?= e($info) ?></p>
<?php endif; ?>
<?php if (!empty($error)): ?>
    <p class="flash-error" role="alert"><?= e($error) ?></p>
<?php endif; ?>

<form method="post" action="/login">
    <?= \app\helpers\Csrf::field() ?>

    <p class="field">
        <label for="email">E-mail</label>
        <input type="email" id="email" name="email" value="<?= e($old['email'] ?? '') ?>" required autofocus>
    </p>
    <p class="field">
        <label for="mot_de_passe">Mot de passe</label>
        <input type="password" id="mot_de_passe" name="mot_de_passe" required>
    </p>
    <p><button class="button-login auth-submit" type="submit">Se connecter</button></p>
</form>

<p class="auth-links"><a href="/forgot-password">Mot de passe oublie ?</a> · <a href="/register">Creer un compte</a></p>
</section>