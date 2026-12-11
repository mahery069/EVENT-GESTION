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
    <a href="#main-content" class="skip-link" style="position: absolute; top: -100%; left: var(--espace-m); padding: var(--espace-s) var(--espace-m); background: var(--rose); color: var(--texte-clair); text-decoration: none; border-radius: var(--rayon-m); z-index: 10000; transition: top var(--transition);">Aller au contenu principal</a>
    <header>
        <div class="container header-content">
            <a href="/" class="header-logo">EventManager</a>
            <button class="hamburger" id="hamburger" aria-label="Menu">
                <span></span>
                <span></span>
                <span></span>
            </button>
            <nav class="header-nav" id="header-nav">
                <?= Navigation::renderMenu() ?>
            </nav>
        </div>
    </header>
    <div class="menu-overlay" id="menu-overlay"></div>

    <div class="container">
        <?= Navigation::renderBreadcrumb($crumbs) ?>

        <?php

        if (class_exists(\app\helpers\Flash::class) && method_exists(\app\helpers\Flash::class, 'renderAll')) {
            echo \app\helpers\Flash::renderAll();
        }
        ?>

        <main id="main-content">
            <?= $content ?>
        </main>
    </div>

    <footer>
        <div class="container">
            <small>&copy; <?= date('Y') ?> EventManager</small>
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const hamburger = document.getElementById('hamburger');
            const headerNav = document.getElementById('header-nav');
            const menuOverlay = document.getElementById('menu-overlay');
            
            if (hamburger && headerNav && menuOverlay) {
                hamburger.addEventListener('click', function() {
                    hamburger.classList.toggle('active');
                    headerNav.classList.toggle('active');
                    menuOverlay.classList.toggle('active');
                    document.body.style.overflow = headerNav.classList.contains('active') ? 'hidden' : '';
                });
                
                menuOverlay.addEventListener('click', function() {
                    hamburger.classList.remove('active');
                    headerNav.classList.remove('active');
                    menuOverlay.classList.remove('active');
                    document.body.style.overflow = '';
                });
                
                // Fermer le menu lors du clic sur un lien
                const navLinks = headerNav.querySelectorAll('a');
                navLinks.forEach(function(link) {
                    link.addEventListener('click', function() {
                        hamburger.classList.remove('active');
                        headerNav.classList.remove('active');
                        menuOverlay.classList.remove('active');
                        document.body.style.overflow = '';
                    });
                });
            }
        });
    </script>
</body>
</html>