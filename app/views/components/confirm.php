<?php
/**
 * Composant de confirmation de suppression
 * Demande une confirmation avant toute suppression
 * Envoie l'action en POST avec jeton CSRF (jamais en GET)
 * 
 * @param string $message Message de confirmation
 * @param string $action URL de l'action de suppression
 * @param string $cancelUrl URL d'annulation
 * @param string $csrfToken Jeton CSRF
 */
?>

<div class="confirm-dialog">
    <h2>Confirmation de suppression</h2>
    <p><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></p>
    
    <form method="POST" action="<?= htmlspecialchars($action, ENT_QUOTES, 'UTF-8') ?>">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
        <input type="hidden" name="confirmed" value="1">
        
        <div class="form-actions">
            <button type="submit" class="btn btn-danger">Confirmer la suppression</button>
            <a href="<?= htmlspecialchars($cancelUrl, ENT_QUOTES, 'UTF-8') ?>" class="btn btn-outline">Annuler</a>
        </div>
    </form>
</div>
