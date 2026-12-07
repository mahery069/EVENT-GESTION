<h1>Connexion</h1>

<?php if (!empty($info)): ?>
    <p role="status"><?= e($info) ?></p>
<?php endif; ?>
<?php if (!empty($error)): ?>
    <p role="alert"><?= e($error) ?></p>
<?php endif; ?>

<form method="post" action="/login">
    <?= \app\helpers\Csrf::field() ?>

    <p>
        <label for="email">E-mail</label><br>
        <input type="email" id="email" name="email" value="<?= e($old['email'] ?? '') ?>" required autofocus>
    </p>
    <p>
        <label for="mot_de_passe">Mot de passe</label><br>
        <input type="password" id="mot_de_passe" name="mot_de_passe" required>
    </p>
    <p><button type="submit">Se connecter</button></p>
</form>

<p><a href="/forgot-password">Mot de passe oublié ?</a> · <a href="/register">Créer un compte</a></p>