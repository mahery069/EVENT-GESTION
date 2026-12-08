<?php
$currentPage = max(1, (int) ($pagination['current'] ?? 1));
$totalPages = max(1, (int) ($pagination['total'] ?? 1));
?>
<section class="card">
    <h1>Inscriptions</h1>

    <form class="filter-form" method="get" action="/registrations">
        <label for="event-filter">ID evenement
            <input id="event-filter" type="number" min="1" name="event_id" value="<?= e((string) ($filters['event_id'] ?? '')) ?>">
        </label>
        <label for="status-filter-admin">Statut
            <select id="status-filter-admin" name="statut">
                <option value="">Tous</option>
                <?php foreach (['en_attente' => 'En attente', 'confirmee' => 'Confirmee', 'annulee' => 'Annulee'] as $value => $label): ?>
                    <option value="<?= e($value) ?>" <?= ($filters['statut'] ?? '') === $value ? 'selected' : '' ?>><?= e($label) ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <button type="submit">Filtrer</button>
    </form>

    <?php if (empty($registrations)): ?>
        <div class="empty-state" role="status">
            <strong>Aucune inscription</strong>
            <p>Aucun resultat pour les filtres choisis.</p>
        </div>
    <?php else: ?>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Participant</th>
                        <th>Evenement</th>
                        <th>Statut</th>
                        <th>Total</th>
                        <th>Date creation</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($registrations as $registration): ?>
                        <tr>
                            <td><?= (int) $registration['id'] ?></td>
                            <td><?= e($registration['participant_email'] ?? '-') ?></td>
                            <td><?= e($registration['event_titre'] ?? '-') ?></td>
                            <td><?= e($registration['statut'] ?? '-') ?></td>
                            <td><?= e(number_format((float) ($registration['total'] ?? 0), 0, ',', ' ')) ?> Ar</td>
                            <td><?= e($registration['date_creation'] ?? '-') ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>

    <?php if ($totalPages > 1): ?>
        <nav class="pagination" aria-label="Pagination des inscriptions">
            <?php if ($currentPage > 1): ?>
                <a href="/registrations?<?= e(http_build_query(array_merge($filters ?? [], ['page' => $currentPage - 1]))) ?>">Precedent</a>
            <?php endif; ?>
            <span>Page <?= $currentPage ?> sur <?= $totalPages ?></span>
            <?php if ($currentPage < $totalPages): ?>
                <a href="/registrations?<?= e(http_build_query(array_merge($filters ?? [], ['page' => $currentPage + 1]))) ?>">Suivant</a>
            <?php endif; ?>
        </nav>
    <?php endif; ?>
</section>
