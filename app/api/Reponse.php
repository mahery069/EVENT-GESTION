<?php

namespace app\api;

use Flight;

/**
 * Aides pour les reponses JSON de l'API.
 * ok() = reponse de donnee, erreur() = format d'erreur v1 ({ "erreur": "..." }).
 */
class Reponse
{
    /** Reponse JSON (pretty print pour la lisibilite). */
    public static function ok(mixed $data, int $code = 200, array $headers = []): void
    {
        foreach ($headers as $name => $value) {
            header("$name: $value");
        }
        Flight::json($data, $code, true, 'utf-8', JSON_PRETTY_PRINT);
    }

    /** Erreur au format v1 : { "erreur": "message" } */
    public static function erreur(string $message, int $code): void
    {
        self::ok(['erreur' => $message], $code);
    }
}
