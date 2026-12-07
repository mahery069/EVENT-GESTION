<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($title ?? 'EventManager', ENT_QUOTES, 'UTF-8') ?></title>
</head>
<body>
    <header>
        <strong>EventManager</strong>
        <!-- Menu selon le rôle : étape 25 -->
    </header>

    <main>
        <?= $content ?>
    </main>

    <footer>
        <small>&copy; <?= date('Y') ?> EventManager</small>
    </footer>
</body>
</html>