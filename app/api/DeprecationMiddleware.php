<?php

namespace app\api;

/**
 * Middleware de deprecation : marque un groupe de routes comme obsolete.
 * Ajoute les en-tetes Deprecation, Sunset et Link (RFC 8594 / RFC 8288)
 * pour guider les clients vers la version suivante.
 * Les valeurs par defaut ciblent les evenements ; chaque ressource
 * peut passer ses propres valeurs en argument du constructeur.
 */
class DeprecationMiddleware
{
    private string $sunset;
    private string $successor;

    public function __construct(
        string $sunset = 'Wed, 30 Jun 2027 23:59:59 GMT',
        string $successor = '/api/v2/events'
    ) {
        $this->sunset     = $sunset;
        $this->successor  = $successor;
    }

    /** Appele par Flight avant la route. */
    public function before(): void
    {
        $response = \Flight::response();
        $response->header('Deprecation', 'true');
        $response->header('Sunset', $this->sunset);
        $response->header('Link', '<' . $this->successor . '>; rel="successor-version"');
    }
}
