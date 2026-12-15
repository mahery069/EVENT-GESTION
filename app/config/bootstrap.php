<?php

/*
 * This is the file called bootstrap who's job is to make sure that all the
 * required services, plugins, connections, etc. are loaded and ready to go
 * for every request made to the application.
 */
$ds = DIRECTORY_SEPARATOR;
require(__DIR__ . $ds . '..' . $ds . '..' . $ds . 'vendor' . $ds . 'autoload.php');
if (session_status() !== PHP_SESSION_ACTIVE && session_start() === false) {
	throw new RuntimeException('Failed to start the session.');
}
if(file_exists(__DIR__. $ds . 'config.php') === false) {
	Flight::halt(500, 'Config file not found. Please create a config.php file in the app/config directory to get started.');
}

// It is better practice to not use static methods for everything. It makes your
// app much more difficult to unit test easily.
// This is important as it connects any static calls to the same $app object
$app = Flight::app();

/*
 * Load the config file
 * P.S. When you require a php file and that file returns an array, the array
 * will be returned by the require statement where you can assign it to a var.
 */
$config = require('config.php');

/*
 * Load the services file.
 * A "service" is basically something special that you want to use in your app.
 * For instance, need a database connection? You can set up a database service.
 * Need caching? You can setup a Redis service
 * Need to send email? You can setup a mailgun/sendgrid/whatever service to send emails.
 * Need to send SMS? You can setup a Twilio service.
 * 
 * All the services and how they are configured are setup in the services file.
 * In many cases, services are all attached to something called a "services container"
 * or more simply, a "container". The container manages if you should share the same
 * service, or if you should create a new instance of the service every time you need it.
 * That's a discussion for another day. Suffice to say, that Flight has a basic concept
 * of a services container by registering classes to the Engine class.
 */ 
require('services.php');
$app->set('flight.handle_errors', true);

// Whip out the ol' router and we'll pass that to the routes file
$router = $app->router();

/*
 * Load the routes files. the $router variable above is passed into the routes files
 * below so that you can define routes in those files.
 * A route is really just a URL, but saying route makes you sound cooler.
 * When someone hits that URL, you point them to a function or method 
 * that will handle the request.
 */
require('routes.php');
require('routes_events.php');
require(__DIR__ . '/../api/v1/routes/events.php');
require(__DIR__ . '/../api/v2/routes/events.php');
require('notfound.php');
require(__DIR__ . '/../api/routes.php');

/* ---------- Réglages et utilitaires ---------- */
// URL publique de l'application (liens envoyés par e-mail) : jamais déduite de l'en-tête Host
Flight::set('app.url', 'http://localhost:8000');

// Échappe une valeur avant de l'afficher dans une vue
function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

/* ---------- Erreur globale ---------- */
// L'utilisateur voit un message générique ; le détail technique va dans app/log/error.log
Flight::map('error', function (Throwable $e) {
    error_log(
        '[' . date('Y-m-d H:i:s') . '] ' . get_class($e) . ' : ' . $e->getMessage()
        . ' (' . $e->getFile() . ':' . $e->getLine() . ")\n" . $e->getTraceAsString() . "\n\n",
        3,
        __DIR__ . '/../log/error.log'
    );

    // Si c'est une requête API, retourner du JSON
    $requestUri = $_SERVER['REQUEST_URI'] ?? '';
    if (str_starts_with($requestUri, '/api/')) {
        Flight::json(['erreur' => 'Erreur interne du serveur'], 500);
        return;
    }

    try {
        ob_start();
        Flight::render('error', [], 'content');
        Flight::render('layout', ['title' => 'Erreur']);
        $html = ob_get_clean();
    } catch (Throwable $t) {
        if (ob_get_level() > 0) {
            ob_end_clean();
        }
        $html = '<h1>Une erreur est survenue</h1><p><a href="/">Retour à l\'accueil</a></p>';
    }

    Flight::halt(500, $html);
});

/* ---------- Erreur 404 ---------- */
Flight::map('notFound', function () {
    // Si c'est une requête API, retourner du JSON
    $requestUri = $_SERVER['REQUEST_URI'] ?? '';
    if (str_starts_with($requestUri, '/api/')) {
        Flight::json(['erreur' => 'Route non trouvée'], 404);
        return;
    }

    Flight::halt(404, '<h1>404 Not Found</h1><h3>The page you have requested could not be found.</h3>');
});

// At this point, your app should have all the instructions it needs and it'll
// "start" processing everything. This is where the magic happens.
$app->start();
/*
 .----..---.  .--.  .----.  .---.     .---. .-. .-.  .--.  .---.    .----. .-. .-..----. .----..-.  .-.
{ {__ {_   _}/ {} \ | {}  }{_   _}   {_   _}| {_} | / {} \{_   _}   | {}  }| { } || {}  }| {}  }\ \/ / 
.-._} } | | /  /\  \| .-. \  | |       | |  | { } |/  /\  \ | |     | .--' | {_} || .--' | .--'  }  {  
`----'  `-' `-'  `-'`-' `-'  `-'       `-'  `-' `-'`-'  `-' `-'     `-'    `-----'`-'    `-'     `--'  
*/