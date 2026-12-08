<h1><?= e($title) ?></h1>

<?php if ($errors): ?>
    <div role="alert">
        <p>Veuillez corriger les erreurs suivantes :</p>
        <ul>
            <?php foreach ($errors as $error): ?>
                <li><?= e($error) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form method="post" action="<?= e($action) ?>">
    <?= \app\helpers\Csrf::field() ?>
    <p>
        <label for="nom">Nom</label><br>
        <input type="text" id="nom" name="nom" maxlength="100" value="<?= e($participant['nom'] ?? '') ?>" required>
        <?php if (!empty($errors['nom'])): ?><span role="alert"><?= e($errors['nom']) ?></span><?php endif; ?>
    </p>
    <p>
        <label for="email">E-mail</label><br>
        <input type="email" id="email" name="email" value="<?= e($participant['email'] ?? '') ?>" required>
        <?php if (!empty($errors['email'])): ?><span role="alert"><?= e($errors['email']) ?></span><?php endif; ?>
    </p>
    <p>
        <label for="telephone">Téléphone (facultatif)</label><br>
        <input type="tel" id="telephone" name="telephone" maxlength="30" value="<?= e($participant['telephone'] ?? '') ?>">
        <?php if (!empty($errors['telephone'])): ?><span role="alert"><?= e($errors['telephone']) ?></span><?php endif; ?>
    </p>
    <button type="submit">Enregistrer</button>
    <a href="/participants">Annuler</a>
</form>
