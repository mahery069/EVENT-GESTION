<h1>Gérer les catégories</h1>

<?php if (!empty($message)): ?>
    <p role="status"><?= e($message) ?></p>
<?php endif; ?>
<?php if (!empty($error)): ?>
    <p role="alert"><?= e($error) ?></p>
<?php endif; ?>

<section aria-labelledby="create-category-heading">
    <h2 id="create-category-heading">Créer une catégorie</h2>
    <form method="post" action="/admin/categories">
        <?= \app\helpers\Csrf::field() ?>
        <label for="nouvelle-categorie">Nom</label>
        <input type="text" id="nouvelle-categorie" name="nom" maxlength="100" required>
        <button type="submit">Créer</button>
    </form>
</section>

<h2>Catégories existantes</h2>
<?php if (!$categories): ?>
    <p>Aucune catégorie n'a encore été créée.</p>
<?php else: ?>
    <table>
        <thead>
            <tr>
                <th>Nom</th>
                <th>Événements liés</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($categories as $category): ?>
                <tr>
                    <td>
                        <form method="post" action="/admin/categories/<?= (int) $category['id'] ?>">
                            <?= \app\helpers\Csrf::field() ?>
                            <label>
                                <span class="visually-hidden">Nom de catégorie</span>
                                <input type="text" name="nom" maxlength="100" value="<?= e($category['nom']) ?>" required>
                            </label>
                            <button type="submit">Modifier</button>
                        </form>
                    </td>
                    <td><?= (int) $category['evenements'] ?></td>
                    <td>
                        <?php if ((int) $category['evenements'] === 0): ?>
                            <form method="post" action="/admin/categories/<?= (int) $category['id'] ?>/delete">
                                <?= \app\helpers\Csrf::field() ?>
                                <button type="submit">Supprimer</button>
                            </form>
                        <?php else: ?>
                            <span>Suppression impossible : catégorie utilisée</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>
