<?php

namespace app\helpers;

class Flash
{
    /**
     * Stocker un message en session
     */
    public static function setFlash(string $type, string $message): void
    {
        $_SESSION['_flash'][$type] = $message;
    }
    
    /**
     * Stocker un message de succès
     */
    public static function success(string $message): void
    {
        self::setFlash('success', $message);
    }
    
    /**
     * Stocker un message d'erreur
     */
    public static function error(string $message): void
    {
        self::setFlash('error', $message);
    }
    
    /**
     * Stocker un message d'information
     */
    public static function info(string $message): void
    {
        self::setFlash('info', $message);
    }
    
    /**
     * Récupérer un message de session et le supprimer
     */
    public static function getFlash(string $type): ?string
    {
        $message = $_SESSION['_flash'][$type] ?? null;
        unset($_SESSION['_flash'][$type]);
        
        // Nettoyer le tableau si vide
        if (empty($_SESSION['_flash'])) {
            unset($_SESSION['_flash']);
        }
        
        return $message;
    }
    
    /**
     * Récupérer tous les messages de session
     */
    public static function getAll(): array
    {
        $messages = $_SESSION['_flash'] ?? [];
        unset($_SESSION['_flash']);
        
        return $messages;
    }
    
    /**
     * Afficher un message de session
     */
    public static function renderFlash(string $type): void
    {
        $message = self::getFlash($type);

        if ($message) {
            $role = $type === 'error' ? ' role="alert"' : ' role="status"';
            echo '<div class="flash flash-' . htmlspecialchars($type, ENT_QUOTES, 'UTF-8') . '"' . $role . '>';
            echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8');
            echo '</div>';
        }
    }

    /**
     * Afficher tous les messages de session
     */
    public static function renderAll(): void
    {
        $messages = self::getAll();

        foreach ($messages as $type => $message) {
            $role = $type === 'error' ? ' role="alert"' : ' role="status"';
            echo '<div class="flash flash-' . htmlspecialchars($type, ENT_QUOTES, 'UTF-8') . '"' . $role . '>';
            echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8');
            echo '</div>';
        }
    }
    
    /**
     * Vérifier s'il y a un message d'un certain type
     */
    public static function has(string $type): bool
    {
        return isset($_SESSION['_flash'][$type]);
    }
    
    /**
     * Vérifier s'il y a des messages
     */
    public static function hasAny(): bool
    {
        return !empty($_SESSION['_flash']);
    }
}
