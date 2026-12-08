<h1>Gerer les categories</h1>

<?php if (!empty($message)): ?>
    <p class="flash-success" role="status"><?= e($message) ?></p>
<?php endif; ?>
<?php if (!empty($error)): ?>
    <p class="flash-error" role="alert"><?= e($error) ?></p>
<?php endif; ?>

<section class="card" aria-labelledby="create-category-heading">
    <h2 id="create-category-heading">Creer une categorie</h2>
    <form method="post" action="/admin/categories">
        <?= \app\helpers\Csrf::field() ?>
        <div class="field">
            <label for="nouvelle-categorie">Nom</label>
            <input type="text" id="nouvelle-categorie" name="nom" maxlength="100" required>
        </div>
        <button type="submit">Creer</button>
    </form>
</section>

<h2>Categories existantes</h2>
<?php if (!$categories): ?>
    <div class="empty-state" role="status"><strong>Aucune categorie</strong></div>
<?php else: ?>
    <div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>Nom</th>
                <th>Evenements lies</th>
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
                                <span class="visually-hidden">Nom de categorie</span>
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
                            <span>Suppression impossible : categorie utilisee</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    </div>
<?php endif; ?>
