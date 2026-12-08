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
    echo '<div class="loading-state" role="status" aria-live="polite">';
    echo '<p>' . htmlspecialchars($message, ENT_QUOTES, 'UTF-8') . '</p>';
    echo '<div class="skeleton" aria-hidden="true"></div>';
    echo '<div class="skeleton" aria-hidden="true"></div>';
    echo '<div class="skeleton" aria-hidden="true"></div>';
    echo '<button class="loading-button" type="button" disabled><span class="spinner" aria-hidden="true"></span>Chargement</button>';
    echo '</div>';
}

/**
 * Afficher un état vide
 */
function renderEmptyState(string $message = 'Aucun resultat trouve'): void
{
    echo '<div class="empty-state" role="status">';
    echo '<strong>' . htmlspecialchars($message, ENT_QUOTES, 'UTF-8') . '</strong>';
    echo '</div>';
}

/**
 * Afficher un état d'erreur
 */
function renderError(string $message = 'Une erreur est survenue'): void
{
    echo '<div class="error-state" role="alert">';
    echo '<p>' . htmlspecialchars($message, ENT_QUOTES, 'UTF-8') . '</p>';
    echo '</div>';
}

/**
 * Afficher un état vide avec action
 */
function renderEmptyStateWithAction(string $message, string $actionLabel, string $actionUrl): void
{
    echo '<div class="empty-state" role="status">';
    echo '<strong>' . htmlspecialchars($message, ENT_QUOTES, 'UTF-8') . '</strong>';
    echo '<a class="button" href="' . htmlspecialchars($actionUrl, ENT_QUOTES, 'UTF-8') . '">';
    echo htmlspecialchars($actionLabel, ENT_QUOTES, 'UTF-8');
    echo '</a>';
    echo '</div>';
}
