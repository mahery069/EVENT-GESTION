<?php $user = \app\helpers\Session::currentUser(); ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title ?? 'EventManager') ?></title>
</head>
<body>
    <header>
        <strong><a href="/">EventManager</a></strong>
        <!-- Menu complet selon le rôle : étape 25 -->
        <nav>
            <?php if ($user): ?>
                <span><?= e($user['nom']) ?> (<?= e($user['role']) ?>)</span>
                <form method="post" action="/logout" style="display:inline">
                    <?= \app\helpers\Csrf::field() ?>
                    <button type="submit">Se déconnecter</button>
                </form>
            <?php else: ?>
                <a href="/login">Connexion</a> · <a href="/register">Inscription</a>
            <?php endif; ?>
        </nav>
    </header>

    <main>
        <?= $content ?>
    </main>

    <footer>
        <small>&copy; <?= date('Y') ?> EventManager</small>
    </footer>
</body>
</html>