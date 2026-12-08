<section class="auth-card">
<h1>Nouveau mot de passe</h1>

<?php if (isset($errors['token'])): ?>
    <p class="flash-error" role="alert"><?= e($errors['token']) ?></p>
    <p><a href="/forgot-password">Refaire une demande</a></p>
<?php else: ?>
    <form method="post" action="/reset-password/<?= e($token) ?>">
        <?= \app\helpers\Csrf::field() ?>
        <p class="field">
            <label for="mot_de_passe">Nouveau mot de passe (8 caracteres minimum)</label>
            <input type="password" id="mot_de_passe" name="mot_de_passe" required minlength="8" autofocus>
            <?php if (isset($errors['mot_de_passe'])): ?><small class="field-error" role="alert"><?= e($errors['mot_de_passe']) ?></small><?php endif; ?>
        </p>
        <p class="field">
            <label for="confirmation">Confirmer</label>
            <input type="password" id="confirmation" name="confirmation" required minlength="8">
            <?php if (isset($errors['confirmation'])): ?><small class="field-error" role="alert"><?= e($errors['confirmation']) ?></small><?php endif; ?>
        </p>
        <p><button class="auth-submit" type="submit">Enregistrer</button></p>
    </form>
<?php endif; ?>
</section>