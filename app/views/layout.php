<?php

use app\helpers\Navigation;

// Fil d'Ariane : fourni par la page ($breadcrumb), sinon simplement le titre de la page
$crumbs = $breadcrumb ?? (isset($title) && $title !== 'Accueil' ? [['label' => $title]] : []);
?>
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
        <?= Navigation::renderMenu() ?>
    </header>

    <?= Navigation::renderBreadcrumb($crumbs) ?>

    <?php

    if (function_exists('renderFlash')) {
        renderFlash();
    } elseif (class_exists(\app\helpers\Flash::class) && method_exists(\app\helpers\Flash::class, 'renderFlash')) {
        echo \app\helpers\Flash::renderFlash();
    }
    ?>

    <main>
        <?= $content ?>
    </main>

    <footer>
        <small>&copy; <?= date('Y') ?> EventManager</small>
    </footer>
</body>
</html>