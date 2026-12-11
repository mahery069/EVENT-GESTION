<?php

use app\helpers\Navigation;

// Fil d'Ariane : fourni par la page ($breadcrumb), sinon simplement le titre de la page
$crumbs = $breadcrumb ?? (isset($title) && $title !== 'Accueil' ? [['label' => $title]] : []);
?>
<!DOCTYPE html>
<html lang="<?= e(\app\helpers\Lang::lang()) ?>">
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

    <div id="offline-banner" class="flash flash-error" role="alert" hidden
         style="position: sticky; top: 0; z-index: 9999;">
        <p><?= e(\app\helpers\Lang::t('offline.banner')) ?></p>
        <button type="button" id="offline-retry" class="btn btn-secondary"><?= e(\app\helpers\Lang::t('offline.retry')) ?></button>
    </div>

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

        // Detection connexion : bandeau si le reseau tombe, retry au retour en ligne
        (function() {
            const banner = document.getElementById('offline-banner');
            const retryBtn = document.getElementById('offline-retry');
            if (!banner) return;

            function refresh() {
                banner.hidden = navigator.onLine;
                if (retryBtn) retryBtn.disabled = navigator.onLine;
            }
            window.addEventListener('online', refresh);
            window.addEventListener('offline', refresh);
            refresh();

            if (retryBtn) {
                retryBtn.addEventListener('click', function() {
                    location.reload();
                });
            }
        })();

        // Conservation de la saisie : les valeurs des formulaires sont gardees
        // dans sessionStorage pour survivre a une perte de connexion.
        // Les champs password ne sont jamais conserves.
        (function() {
            const PREFIX = 'em_form_';
            const forms = document.querySelectorAll('form[method="post"]');

            forms.forEach(function(form, index) {
                const key = PREFIX + location.pathname + '_' + index;
                const fields = form.querySelectorAll('input:not([type="password"]):not([type="hidden"]), textarea, select');

                // Restauration : ne remplit que les champs vides
                try {
                    const saved = JSON.parse(sessionStorage.getItem(key) || '{}');
                    fields.forEach(function(field) {
                        if (saved[field.name] !== undefined && field.value === '') {
                            if (field.type === 'checkbox') {
                                field.checked = !!saved[field.name];
                            } else {
                                field.value = saved[field.name];
                            }
                        }
                    });
                } catch (e) { /*donnees corrompues : on ignore*/ }

                fields.forEach(function(field) {
                    field.addEventListener('input', function() {
                        let saved = {};
                        try { saved = JSON.parse(sessionStorage.getItem(key) || '{}'); } catch (e) {}
                        saved[field.name] = field.type === 'checkbox' ? field.checked : field.value;
                        sessionStorage.setItem(key, JSON.stringify(saved));
                    });
                    if (field.type === 'checkbox') {
                        field.addEventListener('change', function() {
                            let saved = {};
                            try { saved = JSON.parse(sessionStorage.getItem(key) || '{}'); } catch (e) {}
                            saved[field.name] = field.checked;
                            sessionStorage.setItem(key, JSON.stringify(saved));
                        });
                    }
                });

                // Nettoyage apres un envoi reussi (la page est rechargee)
                form.addEventListener('submit', function() {
                    sessionStorage.removeItem(key);
                });
            });
        })();

        // Anti-doublon : desactive les boutons submit pendant l'envoi
        // pour empecher un double-clic ou un renvoi automatique.
        // La verification d'unicite reste faite cote serveur.
        (function() {
            document.querySelectorAll('form[method="post"]').forEach(function(form) {
                form.addEventListener('submit', function() {
                    const buttons = form.querySelectorAll('button[type="submit"], input[type="submit"]');
                    buttons.forEach(function(btn) {
                        btn.disabled = true;
                        if (btn.tagName === 'BUTTON') {
                            btn.dataset.label = btn.textContent;
                            btn.textContent = '<?= e(\app\helpers\Lang::t('common.sending')) ?>';
                        }
                    });
                });
            });
        })();
    </script>
</body>
</html>