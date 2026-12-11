<div class="card">
    <h1 class="card-title">Participants</h1>

    <?php if (!empty($message)): ?>
        <div class="flash flash-success">
            <p role="status"><?= e($message) ?></p>
        </div>
    <?php endif; ?>

    <div class="form-actions">
        <a href="/participants/create" class="btn btn-primary">Créer un participant</a>
    </div>

    <form method="get" action="/participants" class="form-group">
        <div class="d-flex gap-m flex-wrap">
            <div style="flex: 1; min-width: 150px;">
                <label class="form-label" for="search">Rechercher</label>
                <input type="search" id="search" name="search" value="<?= e($filters['search']) ?>" class="form-input">
            </div>
            <div style="flex: 1; min-width: 150px;">
                <label class="form-label" for="compte">Compte utilisateur</label>
                <select id="compte" name="compte" class="form-select">
                    <option value="">Tous</option>
                    <option value="1" <?= $filters['compte'] === '1' ? 'selected' : '' ?>>Avec compte</option>
                    <option value="0" <?= $filters['compte'] === '0' ? 'selected' : '' ?>>Sans compte</option>
                </select>
            </div>
            <div style="flex: 1; min-width: 150px;">
                <label class="form-label" for="inscription">Inscription active</label>
                <select id="inscription" name="inscription" class="form-select">
                    <option value="">Toutes</option>
                    <option value="1" <?= $filters['inscription'] === '1' ? 'selected' : '' ?>>Oui</option>
                    <option value="0" <?= $filters['inscription'] === '0' ? 'selected' : '' ?>>Non</option>
                </select>
            </div>
            <div style="flex: 1; min-width: 150px;">
                <label class="form-label" for="sort">Trier par</label>
                <select id="sort" name="sort" class="form-select">
                    <?php foreach (['nom' => 'Nom', 'email' => 'E-mail', 'telephone' => 'Téléphone', 'date_creation' => 'Date de création'] as $key => $label): ?>
                        <option value="<?= e($key) ?>" <?= $sort['by'] === $key ? 'selected' : '' ?>><?= e($label) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div style="flex: 1; min-width: 150px;">
                <label class="form-label" for="order">Ordre</label>
                <select name="order" id="order" class="form-select">
                    <option value="ASC" <?= $sort['order'] === 'ASC' ? 'selected' : '' ?>>Croissant</option>
                    <option value="DESC" <?= $sort['order'] === 'DESC' ? 'selected' : '' ?>>Décroissant</option>
                </select>
            </div>
            <div class="d-flex align-items-end">
                <button type="submit" class="btn btn-secondary">Appliquer</button>
            </div>
        </div>
    </form>

    <?php if (!$participants): ?>
        <div class="empty-state">
            <p>Aucun participant ne correspond à la recherche.</p>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th scope="col">Nom</th>
                        <th scope="col">E-mail</th>
                        <th scope="col">Téléphone</th>
                        <th scope="col">Compte</th>
                        <th scope="col">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($participants as $participant): ?>
                        <tr>
                            <td><?= e($participant['nom']) ?></td>
                            <td><?= e($participant['email']) ?></td>
                            <td><?= e($participant['telephone'] ?? '—') ?></td>
                            <td>
                                <?php if ($participant['user_id'] === null): ?>
                                    <span class="badge badge-warning">Non</span>
                                <?php else: ?>
                                    <span class="badge badge-success">Oui</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="/participants/<?= (int) $participant['id'] ?>" class="btn btn-outline" aria-label="Voir <?= e($participant['nom']) ?>">Voir</a>
                                <a href="/participants/<?= (int) $participant['id'] ?>/edit" class="btn btn-secondary" aria-label="Modifier <?= e($participant['nom']) ?>">Modifier</a>
                                <a href="/participants/<?= (int) $participant['id'] ?>/delete" class="btn btn-danger" aria-label="Supprimer <?= e($participant['nom']) ?>">Supprimer</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>

    <?php
    $query = array_filter([
        'search' => $filters['search'],
        'compte' => $filters['compte'],
        'inscription' => $filters['inscription'],
        'sort' => $sort['by'],
        'order' => $sort['order'],
        'per_page' => $pagination['per_page'],
    ], static function ($value) { return $value !== ''; });
    ?>
    <nav aria-label="Pagination" class="pagination">
        <p>Page <?= (int) $pagination['current'] ?> sur <?= max(1, (int) $pagination['total_pages']) ?> — <?= (int) $pagination['total_items'] ?> participant(s)</p>
        <?php if ($pagination['current'] > 1): ?>
            <a href="/participants?<?= e(http_build_query($query + ['page' => $pagination['current'] - 1])) ?>" rel="prev">Précédent</a>
        <?php endif; ?>
        <?php if ($pagination['current'] < $pagination['total_pages']): ?>
            <a href="/participants?<?= e(http_build_query($query + ['page' => $pagination['current'] + 1])) ?>" rel="next">Suivant</a>
        <?php endif; ?>
    </nav>
</div>
