<div class="card">
    <h1 class="card-title">Journal des actions</h1>

    <form method="get" action="/admin/journal" class="form-filters" role="search">
        <div class="form-group">
            <label class="form-label" for="action">Action</label>
            <select name="action" id="action" class="form-select">
                <option value="">Toutes</option>
                <?php foreach ($actions as $a): ?>
                    <option value="<?= e($a) ?>" <?= ($filters['action'] ?? '') === $a ? 'selected' : '' ?>><?= e($a) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label class="form-label" for="user_id">Utilisateur</label>
            <select name="user_id" id="user_id" class="form-select">
                <option value="">Tous</option>
                <?php foreach ($users as $u): ?>
                    <option value="<?= (int) $u['id'] ?>" <?= (int) ($filters['user_id'] ?? 0) === (int) $u['id'] ? 'selected' : '' ?>><?= e($u['nom']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label class="form-label" for="date_from">Du</label>
            <input type="date" name="date_from" id="date_from" class="form-input" value="<?= e($filters['date_from'] ?? '') ?>">
        </div>
        <div class="form-group">
            <label class="form-label" for="date_to">Au</label>
            <input type="date" name="date_to" id="date_to" class="form-input" value="<?= e($filters['date_to'] ?? '') ?>">
        </div>
        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Filtrer</button>
            <a href="/admin/journal" class="btn btn-secondary">Réinitialiser</a>
        </div>
    </form>

    <?php if (empty($entries)): ?>
        <div class="empty-state">
            <p>Aucune action journalisée pour ces filtres.</p>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th scope="col">Date</th>
                        <th scope="col">Utilisateur</th>
                        <th scope="col">Action</th>
                        <th scope="col">Entité</th>
                        <th scope="col">Détails</th>
                        <th scope="col">Adresse IP</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($entries as $entry): ?>
                        <tr>
                            <td><?= e($entry['date_creation']) ?></td>
                            <td><?= e($entry['user_nom'] ?? 'Anonyme') ?><?= $entry['user_email'] ? ' (' . e($entry['user_email']) . ')' : '' ?></td>
                            <td><span class="badge badge-info"><?= e($entry['action']) ?></span></td>
                            <td><?= e($entry['entite']) ?><?= $entry['entite_id'] !== null ? ' #' . (int) $entry['entite_id'] : '' ?></td>
                            <td><small><?= e($entry['details'] ?? '—') ?></small></td>
                            <td><?= e($entry['adresse_ip'] ?? '—') ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <?php if ($pagination['total'] > 1): ?>
            <nav aria-label="Pagination" class="pagination">
                <p>Page <?= (int) $pagination['current'] ?> sur <?= (int) $pagination['total'] ?> — <?= (int) $pagination['total_items'] ?> action(s)</p>
                <?php if ($pagination['current'] > 1): ?>
                    <a href="/admin/journal?<?= e(http_build_query($filters + ['page' => $pagination['current'] - 1])) ?>" rel="prev">Précédent</a>
                <?php endif; ?>
                <?php if ($pagination['current'] < $pagination['total']): ?>
                    <a href="/admin/journal?<?= e(http_build_query($filters + ['page' => $pagination['current'] + 1])) ?>" rel="next">Suivant</a>
                <?php endif; ?>
            </nav>
        <?php endif; ?>
    <?php endif; ?>
</div>
