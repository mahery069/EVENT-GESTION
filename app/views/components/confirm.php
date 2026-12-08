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

<div class="confirm-dialog" role="group" aria-labelledby="confirm-delete-title">
    <h2 id="confirm-delete-title">Confirmation de suppression</h2>
    <p><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></p>
    
    <form method="POST" action="<?= htmlspecialchars($action, ENT_QUOTES, 'UTF-8') ?>">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
        <input type="hidden" name="confirmed" value="1">
        
        <button class="button-danger" type="submit">Confirmer la suppression</button>
        <a class="button button-secondary" href="<?= htmlspecialchars($cancelUrl, ENT_QUOTES, 'UTF-8') ?>">Annuler</a>
    </form>
</div>
