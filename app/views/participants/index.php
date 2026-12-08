<h1>Participants</h1>

<?php if (!empty($message)): ?>
    <p role="status"><?= e($message) ?></p>
<?php endif; ?>

<p><a href="/participants/create">Créer un participant</a></p>

<form method="get" action="/participants">
    <label for="search">Rechercher</label>
    <input type="search" id="search" name="search" value="<?= e($filters['search']) ?>">

    <label for="compte">Compte utilisateur</label>
    <select id="compte" name="compte">
        <option value="">Tous</option>
        <option value="1" <?= $filters['compte'] === '1' ? 'selected' : '' ?>>Avec compte</option>
        <option value="0" <?= $filters['compte'] === '0' ? 'selected' : '' ?>>Sans compte</option>
    </select>

    <label for="inscription">Inscription active</label>
    <select id="inscription" name="inscription">
        <option value="">Toutes</option>
        <option value="1" <?= $filters['inscription'] === '1' ? 'selected' : '' ?>>Oui</option>
        <option value="0" <?= $filters['inscription'] === '0' ? 'selected' : '' ?>>Non</option>
    </select>

    <label for="sort">Trier par</label>
    <select id="sort" name="sort">
        <?php foreach (['nom' => 'Nom', 'email' => 'E-mail', 'telephone' => 'Téléphone', 'date_creation' => 'Date de création'] as $key => $label): ?>
            <option value="<?= e($key) ?>" <?= $sort['by'] === $key ? 'selected' : '' ?>><?= e($label) ?></option>
        <?php endforeach; ?>
    </select>
    <select name="order" aria-label="Ordre de tri">
        <option value="ASC" <?= $sort['order'] === 'ASC' ? 'selected' : '' ?>>Croissant</option>
        <option value="DESC" <?= $sort['order'] === 'DESC' ? 'selected' : '' ?>>Décroissant</option>
    </select>
    <button type="submit">Appliquer</button>
</form>

<?php if (!$participants): ?>
    <p>Aucun participant ne correspond à la recherche.</p>
<?php else: ?>
    <table>
        <thead>
            <tr><th>Nom</th><th>E-mail</th><th>Téléphone</th><th>Compte</th><th>Actions</th></tr>
        </thead>
        <tbody>
            <?php foreach ($participants as $participant): ?>
                <tr>
                    <td><?= e($participant['nom']) ?></td>
                    <td><?= e($participant['email']) ?></td>
                    <td><?= e($participant['telephone'] ?? '—') ?></td>
                    <td><?= $participant['user_id'] === null ? 'Non' : 'Oui' ?></td>
                    <td>
                        <a href="/participants/<?= (int) $participant['id'] ?>">Voir</a>
                        <a href="/participants/<?= (int) $participant['id'] ?>/edit">Modifier</a>
                        <a href="/participants/<?= (int) $participant['id'] ?>/delete">Supprimer</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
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
<nav aria-label="Pagination">
    <p>Page <?= (int) $pagination['current'] ?> sur <?= max(1, (int) $pagination['total_pages']) ?> — <?= (int) $pagination['total_items'] ?> participant(s)</p>
    <?php if ($pagination['current'] > 1): ?>
        <a href="/participants?<?= e(http_build_query($query + ['page' => $pagination['current'] - 1])) ?>">Précédent</a>
    <?php endif; ?>
    <?php if ($pagination['current'] < $pagination['total_pages']): ?>
        <a href="/participants?<?= e(http_build_query($query + ['page' => $pagination['current'] + 1])) ?>">Suivant</a>
    <?php endif; ?>
</nav>
