<?php

namespace app\api;

/**
 * Middleware de deprecation : marque un groupe de routes comme obsolete.
 * Ajoute les en-tetes Deprecation, Sunset et Link (RFC 8594 / RFC 8288)
 * pour guider les clients vers la version suivante.
 */
class DeprecationMiddleware
{
    private string $sunset;
    private string $successor;

    public function __construct(string $sunset = '', string $successor = '')
    {
        $this->sunset     = $sunset;
        $this->successor  = $successor;
    }

    /** Appele par Flight avant la route. Retourne null pour continuer. */
    public function before(array $params): ?bool
    {
        header('Deprecation: true');
        if ($this->successor !== '') {
            header('Link: <' . $this->successor . '>; rel="successor-version"');
        }
        if ($this->sunset !== '') {
            header("Sunset: {$this->sunset}");
        }
        return null;
    }
}
