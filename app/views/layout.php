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
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
    <header class="site-header">
        <div class="header-inner">
            <a class="brand" href="/" aria-label="EventManager - accueil">Event<span>Manager</span></a>
            <form class="header-search" method="get" action="/events" role="search">
                <label class="visually-hidden" for="header-event-search">Rechercher un evenement ou un lieu</label>
                <input type="search" id="header-event-search" name="search" placeholder="Rechercher un evenement, un lieu...">
                <button type="submit" aria-label="Rechercher">⌕</button>
            </form>
            <?= Navigation::renderMenu() ?>
        </div>
    </header>

    <div class="breadcrumbs"><?= Navigation::renderBreadcrumb($crumbs) ?></div>

    <div class="flash-container"><?php \app\helpers\Flash::renderAll(); ?></div>

    <main>
        <?= $content ?>
    </main>

    <footer>
        <small>&copy; <?= date('Y') ?> EventManager</small>
    </footer>
</body>
</html>