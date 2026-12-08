<?php
$currentPage = max(1, (int) ($pagination['current'] ?? 1));
$totalPages = max(1, (int) ($pagination['total'] ?? 1));
?>
<section class="card">
    <h1>Mes inscriptions</h1>

    <form class="filter-form" method="get" action="/my-registrations">
        <label for="status-filter">Statut
            <select id="status-filter" name="statut">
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
            <p>Vous n avez pas encore reserve de place.</p>
        </div>
    <?php else: ?>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Evenement</th>
                        <th>Date</th>
                        <th>Statut</th>
                        <th>Total</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($registrations as $registration): ?>
                        <tr>
                            <td><?= e($registration['event_titre'] ?? '-') ?></td>
                            <td><?= e($registration['event_date'] ?? '-') ?></td>
                            <td><?= e($registration['statut'] ?? '-') ?></td>
                            <td><?= e(number_format((float) ($registration['total'] ?? 0), 0, ',', ' ')) ?> Ar</td>
                            <td>
                                <?php if (($registration['statut'] ?? '') !== 'annulee'): ?>
                                    <form method="post" action="/events/<?= (int) $registration['event_id'] ?>/cancel">
                                        <?= \app\helpers\Csrf::field() ?>
                                        <button type="submit">Annuler</button>
                                    </form>
                                <?php else: ?>
                                    <span>-</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>

    <?php if ($totalPages > 1): ?>
        <nav class="pagination" aria-label="Pagination des inscriptions">
            <?php if ($currentPage > 1): ?>
                <a href="/my-registrations?<?= e(http_build_query(array_merge($filters ?? [], ['page' => $currentPage - 1]))) ?>">Precedent</a>
            <?php endif; ?>
            <span>Page <?= $currentPage ?> sur <?= $totalPages ?></span>
            <?php if ($currentPage < $totalPages): ?>
                <a href="/my-registrations?<?= e(http_build_query(array_merge($filters ?? [], ['page' => $currentPage + 1]))) ?>">Suivant</a>
            <?php endif; ?>
        </nav>
    <?php endif; ?>
</section>
