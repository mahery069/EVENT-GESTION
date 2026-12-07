<h1>Mot de passe oublié</h1>

<?php if ($sent): ?>
    <p role="status">Si un compte existe avec cet e-mail, un lien de réinitialisation vient d'être envoyé (valable 1 heure).</p>
<?php else: ?>
    <?php if (!empty($error)): ?><p role="alert"><?= e($error) ?></p><?php endif; ?>

    <form method="post" action="/forgot-password">
        <?= \app\helpers\Csrf::field() ?>
        <p>
            <label for="email">E-mail du compte</label><br>
            <input type="email" id="email" name="email" value="<?= e($old['email'] ?? '') ?>" required autofocus>
        </p>
        <p><button type="submit">Envoyer le lien</button></p>
    </form>
<?php endif; ?>

<p><a href="/login">Retour à la connexion</a></p>