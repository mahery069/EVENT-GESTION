<?php

namespace app\helpers;

use Flight;
use PDO;

/**
 * Traduction minimale FR/EN.
 * La langue vient de la session ; a la premiere requete d'un utilisateur
 * connecte, elle est chargee depuis user_preferences (persistante entre
 * navigateurs grace a la base).
 */
class Lang
{
    private static ?string $lang = null;
    private static array $strings = [];

    public static function lang(): string
    {
        if (self::$lang === null) {
            self::$lang = self::resolve();
        }
        return self::$lang;
    }

    /** Traduit une cle ; retourne la cle elle-meme si absente. */
    public static function t(string $key): string
    {
        self::load();
        return self::$strings[$key] ?? $key;
    }

    private static function resolve(): string
    {
        if (empty($_SESSION['langue']) && !empty($_SESSION['user_id'])) {
            try {
                $stmt = Flight::db()->prepare('SELECT langue FROM user_preferences WHERE user_id = ?');
                $stmt->execute([(int) $_SESSION['user_id']]);
                $langue = $stmt->fetchColumn();
            } catch (\Throwable $e) {
                $langue = false;
            }
            $_SESSION['langue'] = in_array($langue, ['fr', 'en'], true) ? $langue : 'fr';
        }

        $langue = $_SESSION['langue'] ?? 'fr';
        return in_array($langue, ['fr', 'en'], true) ? $langue : 'fr';
    }

    private static function load(): void
    {
        if (self::$strings !== []) {
            return;
        }
        $file = __DIR__ . '/../lang/' . self::lang() . '.php';
        self::$strings = is_file($file) ? (array) require $file : [];
    }
}
