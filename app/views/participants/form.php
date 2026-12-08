<section class="card form-card">
<h1><?= e($title) ?></h1>

<?php if ($errors): ?>
    <div class="flash-error" role="alert">
        <div>
        <p>Veuillez corriger les erreurs suivantes :</p>
        <ul>
            <?php foreach ($errors as $error): ?>
                <li><?= e($error) ?></li>
            <?php endforeach; ?>
        </ul>
        </div>
    </div>
<?php endif; ?>

<form method="post" action="<?= e($action) ?>">
    <?= \app\helpers\Csrf::field() ?>
    <p class="field">
        <label for="nom">Nom</label>
        <input type="text" id="nom" name="nom" maxlength="100" value="<?= e($participant['nom'] ?? '') ?>" required>
        <?php if (!empty($errors['nom'])): ?><span class="field-error" role="alert"><?= e($errors['nom']) ?></span><?php endif; ?>
    </p>
    <p class="field">
        <label for="email">E-mail</label>
        <input type="email" id="email" name="email" value="<?= e($participant['email'] ?? '') ?>" required>
        <?php if (!empty($errors['email'])): ?><span class="field-error" role="alert"><?= e($errors['email']) ?></span><?php endif; ?>
    </p>
    <p class="field">
        <label for="telephone">Telephone (facultatif)</label>
        <input type="tel" id="telephone" name="telephone" maxlength="30" value="<?= e($participant['telephone'] ?? '') ?>">
        <?php if (!empty($errors['telephone'])): ?><span class="field-error" role="alert"><?= e($errors['telephone']) ?></span><?php endif; ?>
    </p>
    <button type="submit">Enregistrer</button>
    <a class="button button-secondary" href="/participants">Annuler</a>
</form>
</section>
