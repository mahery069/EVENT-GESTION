<h1>Créer un compte</h1>

<form method="post" action="/register">
    <?= \app\helpers\Csrf::field() ?>

    <p>
        <label for="nom">Nom</label><br>
        <input type="text" id="nom" name="nom" value="<?= e($old['nom'] ?? '') ?>" required maxlength="100">
        <?php if (isset($errors['nom'])): ?><br><small role="alert"><?= e($errors['nom']) ?></small><?php endif; ?>
    </p>
    <p>
        <label for="email">E-mail</label><br>
        <input type="email" id="email" name="email" value="<?= e($old['email'] ?? '') ?>" required>
        <?php if (isset($errors['email'])): ?><br><small role="alert"><?= e($errors['email']) ?></small><?php endif; ?>
    </p>
    <p>
        <label for="mot_de_passe">Mot de passe (8 caractères minimum)</label><br>
        <input type="password" id="mot_de_passe" name="mot_de_passe" required minlength="8">
        <?php if (isset($errors['mot_de_passe'])): ?><br><small role="alert"><?= e($errors['mot_de_passe']) ?></small><?php endif; ?>
    </p>
    <p>
        <label for="confirmation">Confirmer le mot de passe</label><br>
        <input type="password" id="confirmation" name="confirmation" required minlength="8">
        <?php if (isset($errors['confirmation'])): ?><br><small role="alert"><?= e($errors['confirmation']) ?></small><?php endif; ?>
    </p>
    <p><button type="submit">Créer mon compte</button></p>
</form>

<p>Déjà inscrit ? <a href="/login">Se connecter</a></p>