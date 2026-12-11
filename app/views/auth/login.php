<div class="card">
    <h1 class="card-title">Connexion</h1>

    <?php if (!empty($info)): ?>
        <div class="flash flash-info">
            <p role="status"><?= e($info) ?></p>
        </div>
    <?php endif; ?>
    <?php if (!empty($error)): ?>
        <div class="flash flash-error">
            <p role="alert"><?= e($error) ?></p>
        </div>
    <?php endif; ?>

    <form method="post" action="/login">
        <?= \app\helpers\Csrf::field() ?>

        <div class="form-group">
            <label class="form-label" for="email">E-mail</label>
            <input type="email" id="email" name="email" value="<?= e($old['email'] ?? '') ?>" required autofocus class="form-input" autocomplete="email">
        </div>
        <div class="form-group">
            <label class="form-label" for="mot_de_passe">Mot de passe</label>
            <input type="password" id="mot_de_passe" name="mot_de_passe" required class="form-input" autocomplete="current-password">
        </div>
        <div class="form-actions">
            <button type="submit" class="btn btn-connexion btn-full">Se connecter</button>
        </div>
    </form>

    <div style="text-align: center; margin-top: var(--espace-m);">
        <a href="/forgot-password" class="btn btn-outline">Mot de passe oublié ?</a>
        <a href="/register" class="btn btn-primary">Créer un compte</a>
    </div>
</div>