<div class="card">
    <h1 class="card-title">Mot de passe oublié</h1>

    <?php if ($sent): ?>
        <div class="flash flash-info">
            <p role="status">Si un compte existe avec cet e-mail, un lien de réinitialisation vient d'être envoyé (valable 1 heure).</p>
        </div>
    <?php else: ?>
        <?php if (!empty($error)): ?><div class="flash flash-error"><p role="alert"><?= e($error) ?></p></div><?php endif; ?>

        <form method="post" action="/forgot-password">
            <?= \app\helpers\Csrf::field() ?>
            <div class="form-group">
                <label class="form-label" for="email">E-mail du compte</label>
                <input type="email" id="email" name="email" value="<?= e($old['email'] ?? '') ?>" required autofocus class="form-input" autocomplete="email">
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-primary btn-full">Envoyer le lien</button>
            </div>
        </form>
    <?php endif; ?>

    <div style="text-align: center; margin-top: var(--espace-m);">
        <a href="/login" class="btn btn-secondary">Retour à la connexion</a>
    </div>
</div>
