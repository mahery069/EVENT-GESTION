<h1>Participants</h1>

<?php if (!empty($message)): ?>
    <p class="flash-success" role="status"><?= e($message) ?></p>
<?php endif; ?>

<p><a class="button" href="/participants/create">Creer un participant</a></p>

<form class="participant-filters" method="get" action="/participants">
    <label for="search">Rechercher
    <input type="search" id="search" name="search" value="<?= e($filters['search']) ?>">
    </label>

    <label for="compte">Compte utilisateur
    <select id="compte" name="compte">
        <option value="">Tous</option>
        <option value="1" <?= $filters['compte'] === '1' ? 'selected' : '' ?>>Avec compte</option>
        <option value="0" <?= $filters['compte'] === '0' ? 'selected' : '' ?>>Sans compte</option>
    </select>
    </label>

    <label for="inscription">Inscription active
    <select id="inscription" name="inscription">
        <option value="">Toutes</option>
        <option value="1" <?= $filters['inscription'] === '1' ? 'selected' : '' ?>>Oui</option>
        <option value="0" <?= $filters['inscription'] === '0' ? 'selected' : '' ?>>Non</option>
    </select>
    </label>

    <label for="sort">Trier par
    <select id="sort" name="sort">
        <?php foreach (['nom' => 'Nom', 'email' => 'E-mail', 'telephone' => 'Telephone', 'date_creation' => 'Date de creation'] as $key => $label): ?>
            <option value="<?= e($key) ?>" <?= $sort['by'] === $key ? 'selected' : '' ?>><?= e($label) ?></option>
        <?php endforeach; ?>
    </select>
    </label>
    <label for="participant-order">Ordre
    <select id="participant-order" name="order" aria-label="Ordre de tri">
        <option value="ASC" <?= $sort['order'] === 'ASC' ? 'selected' : '' ?>>Croissant</option>
        <option value="DESC" <?= $sort['order'] === 'DESC' ? 'selected' : '' ?>>Decroissant</option>
    </select>
    </label>
    <button type="submit">Appliquer</button>
</form>

<?php if (!$participants): ?>
    <div class="empty-state" role="status"><strong>Aucun participant ne correspond a la recherche.</strong></div>
<?php else: ?>
    <div class="table-wrap">
    <table>
        <thead>
            <tr><th>Nom</th><th>E-mail</th><th>Telephone</th><th>Compte</th><th>Actions</th></tr>
        </thead>
        <tbody>
            <?php foreach ($participants as $participant): ?>
                <tr>
                    <td><?= e($participant['nom']) ?></td>
                    <td><?= e($participant['email']) ?></td>
                    <td><?= e($participant['telephone'] ?? '—') ?></td>
                    <td><?= $participant['user_id'] === null ? 'Non' : 'Oui' ?></td>
                    <td>
                        <div class="inline-actions">
                            <a href="/participants/<?= (int) $participant['id'] ?>">Voir</a>
                            <a href="/participants/<?= (int) $participant['id'] ?>/edit">Modifier</a>
                            <a href="/participants/<?= (int) $participant['id'] ?>/delete">Supprimer</a>
                        </div>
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
<nav class="pagination" aria-label="Pagination">
    <span aria-current="page">Page <?= (int) $pagination['current'] ?> sur <?= max(1, (int) $pagination['total_pages']) ?> · <?= (int) $pagination['total_items'] ?> participant(s)</span>
    <?php if ($pagination['current'] > 1): ?>
        <a href="/participants?<?= e(http_build_query($query + ['page' => $pagination['current'] - 1])) ?>">Precedent</a>
    <?php endif; ?>
    <?php if ($pagination['current'] < $pagination['total_pages']): ?>
        <a href="/participants?<?= e(http_build_query($query + ['page' => $pagination['current'] + 1])) ?>">Suivant</a>
    <?php endif; ?>
</nav>
