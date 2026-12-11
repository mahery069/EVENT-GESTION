<?php
/**
 * Composants d'états d'écran
 * Chargement, état vide et erreur sans détail technique
 */

/**
 * Afficher un état de chargement
 */
function renderLoading(string $message = 'Chargement en cours...'): void
{
    echo '<div class="loading-state">';
    echo '<div class="loading-spinner"></div>';
    echo '<p>' . htmlspecialchars($message, ENT_QUOTES, 'UTF-8') . '</p>';
    echo '</div>';
}

/**
 * Afficher un état vide
 */
function renderEmptyState(string $message = 'Aucun résultat trouvé'): void
{
    echo '<div class="empty-state">';
    echo '<div class="empty-state-icon">📭</div>';
    echo '<p>' . htmlspecialchars($message, ENT_QUOTES, 'UTF-8') . '</p>';
    echo '</div>';
}

/**
 * Afficher un état d'erreur
 */
function renderError(string $message = 'Une erreur est survenue'): void
{
    echo '<div class="error-state">';
    echo '<div class="error-state-icon">⚠️</div>';
    echo '<p>' . htmlspecialchars($message, ENT_QUOTES, 'UTF-8') . '</p>';
    echo '</div>';
}

/**
 * Afficher un état vide avec action
 */
function renderEmptyStateWithAction(string $message, string $actionLabel, string $actionUrl): void
{
    echo '<div class="empty-state">';
    echo '<div class="empty-state-icon">📭</div>';
    echo '<p>' . htmlspecialchars($message, ENT_QUOTES, 'UTF-8') . '</p>';
    echo '<a href="' . htmlspecialchars($actionUrl, ENT_QUOTES, 'UTF-8') . '" class="btn btn-primary">';
    echo htmlspecialchars($actionLabel, ENT_QUOTES, 'UTF-8');
    echo '</a>';
    echo '</div>';
}
