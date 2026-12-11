<div class="card">
    <h1 class="card-title">Événements</h1>

    <form method="get" action="/events" class="form-group" id="events-filter-form">
        <div class="d-flex gap-m flex-wrap">
            <div style="flex: 1; min-width: 150px;">
                <label class="form-label" for="search">Rechercher</label>
                <input type="search" id="search" name="search" value="<?= htmlspecialchars($filters['search'] ?? '', ENT_QUOTES, 'UTF-8') ?>" class="form-input" placeholder="Titre, description..." autocomplete="off">
            </div>
            <div style="flex: 1; min-width: 150px;">
                <label class="form-label" for="category_id">Catégorie</label>
                <select id="category_id" name="category_id" class="form-select">
                    <option value="">Toutes</option>
                    <?php foreach ($categories as $category): ?>
                        <option value="<?= htmlspecialchars($category['id'], ENT_QUOTES, 'UTF-8') ?>" <?= ($filters['category_id'] ?? '') == $category['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($category['nom'], ENT_QUOTES, 'UTF-8') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div style="flex: 1; min-width: 150px;">
                <label class="form-label" for="statut">Statut</label>
                <select id="statut" name="statut" class="form-select">
                    <option value="">Tous</option>
                    <option value="planifie" <?= ($filters['statut'] ?? '') == 'planifie' ? 'selected' : '' ?>>Planifié</option>
                    <option value="en_cours" <?= ($filters['statut'] ?? '') == 'en_cours' ? 'selected' : '' ?>>En cours</option>
                    <option value="termine" <?= ($filters['statut'] ?? '') == 'termine' ? 'selected' : '' ?>>Terminé</option>
                    <option value="annule" <?= ($filters['statut'] ?? '') == 'annule' ? 'selected' : '' ?>>Annulé</option>
                </select>
            </div>
            <div style="flex: 1; min-width: 150px;">
                <label class="form-label" for="sort">Trier par</label>
                <select id="sort" name="sort" class="form-select">
                    <option value="date_debut" <?= ($sort['by'] ?? '') == 'date_debut' ? 'selected' : '' ?>>Date</option>
                    <option value="titre" <?= ($sort['by'] ?? '') == 'titre' ? 'selected' : '' ?>>Titre</option>
                    <option value="prix" <?= ($sort['by'] ?? '') == 'prix' ? 'selected' : '' ?>>Prix</option>
                </select>
            </div>
            <div style="flex: 1; min-width: 150px;">
                <label class="form-label" for="order">Ordre</label>
                <select id="order" name="order" class="form-select">
                    <option value="ASC" <?= ($sort['order'] ?? '') == 'ASC' ? 'selected' : '' ?>>Croissant</option>
                    <option value="DESC" <?= ($sort['order'] ?? '') == 'DESC' ? 'selected' : '' ?>>Décroissant</option>
                </select>
            </div>
            <div class="d-flex align-items-end">
                <button type="submit" class="btn btn-secondary">Filtrer</button>
            </div>
        </div>
    </form>
</div>

<?php if (empty($events)): ?>
    <div class="empty-state">
        <div class="empty-state-icon">📭</div>
        <p>Aucun événement trouvé.</p>
    </div>
<?php else: ?>
    <div class="events-grid">
        <?php foreach ($events as $event): ?>
            <div class="event-card">
                <div class="event-card-content">
                    <div class="event-card-date-badge">
                        <?= date('d', strtotime($event['date_debut'])) ?>
                        <br>
                        <?= date('M', strtotime($event['date_debut'])) ?>
                    </div>
                    <h3 class="event-card-title">
                        <a href="/events/<?= htmlspecialchars($event['id'], ENT_QUOTES, 'UTF-8') ?>" style="color: var(--rose); text-decoration: none;">
                            <?= htmlspecialchars($event['titre'], ENT_QUOTES, 'UTF-8') ?>
                        </a>
                    </h3>
                    <div class="event-card-info">
                        <p><?= htmlspecialchars($event['lieu'] ?? '-', ENT_QUOTES, 'UTF-8') ?></p>
                        <p><?= htmlspecialchars($event['category_nom'] ?? '-', ENT_QUOTES, 'UTF-8') ?></p>
                    </div>
                    <div class="event-card-price">
                        <?= number_format($event['prix'], 0, ',', ' ') ?> Ar
                    </div>
                    <div class="event-card-actions d-flex flex-column gap-s mt-auto pt-m">
                        <a href="/events/<?= htmlspecialchars($event['id'], ENT_QUOTES, 'UTF-8') ?>" class="btn btn-outline btn-full">Voir détails</a>
                        <a href="/events/<?= htmlspecialchars($event['id'], ENT_QUOTES, 'UTF-8') ?>" class="btn btn-primary btn-full">Réserver</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php if ($pagination['total'] > 1): ?>
    <nav aria-label="Pagination" class="pagination">
        <p>Page <?= htmlspecialchars($pagination['current'], ENT_QUOTES, 'UTF-8') ?> sur <?= htmlspecialchars($pagination['total'], ENT_QUOTES, 'UTF-8') ?> — <?= htmlspecialchars($pagination['total_items'], ENT_QUOTES, 'UTF-8') ?> événement(s)</p>
        <?php if ($pagination['current'] > 1): ?>
            <a href="/events?page=<?= htmlspecialchars($pagination['current'] - 1, ENT_QUOTES, 'UTF-8') ?>">Précédent</a>
        <?php endif; ?>
        <?php if ($pagination['current'] < $pagination['total']): ?>
            <a href="/events?page=<?= htmlspecialchars($pagination['current'] + 1, ENT_QUOTES, 'UTF-8') ?>">Suivant</a>
        <?php endif; ?>
    </nav>
<?php endif; ?>

<!-- Debounce search (300ms) -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('search');
    const form = document.getElementById('events-filter-form');
    let debounceTimer;

    if (searchInput && form) {
        searchInput.addEventListener('input', function() {
            clearTimeout(debounceTimer);
            debounceTimer = setTimeout(function() {
                form.submit();
            }, 300);
        });

        // Submit aussi sur Entrée (sans attendre debounce)
        searchInput.addEventListener('keydown', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                clearTimeout(debounceTimer);
                form.submit();
            }
        });
    }
});
</script>
