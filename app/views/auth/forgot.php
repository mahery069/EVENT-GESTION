<section class="auth-card">
<h1>Mot de passe oublie</h1>

<?php if ($sent): ?>
    <p class="flash-success" role="status">Si un compte existe avec cet e-mail, un lien de reinitialisation vient d'etre envoye (valable 1 heure).</p>
<?php else: ?>
    <?php if (!empty($error)): ?><p class="flash-error" role="alert"><?= e($error) ?></p><?php endif; ?>

    <form method="post" action="/forgot-password">
        <?= \app\helpers\Csrf::field() ?>
        <p class="field">
            <label for="email">E-mail du compte</label>
            <input type="email" id="email" name="email" value="<?= e($old['email'] ?? '') ?>" required autofocus>
        </p>
        <p><button class="auth-submit" type="submit">Envoyer le lien</button></p>
    </form>
<?php endif; ?>

<p class="auth-links"><a href="/login">Retour a la connexion</a></p>
</section>