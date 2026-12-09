<div class="card">
    <h1 class="card-title">Gérer les catégories</h1>

    <?php if (!empty($message)): ?>
        <div class="flash flash-success">
            <p role="status"><?= e($message) ?></p>
        </div>
    <?php endif; ?>
    <?php if (!empty($error)): ?>
        <div class="flash flash-error">
            <p role="alert"><?= e($error) ?></p>
        </div>
    <?php endif; ?>

    <section aria-labelledby="create-category-heading" style="margin-bottom: var(--espace-xl);">
        <div class="card-header">
            <h2 id="create-category-heading" class="card-title">Créer une catégorie</h2>
        </div>
        <form method="post" action="/admin/categories">
            <?= \app\helpers\Csrf::field() ?>
            <div class="form-group">
                <label class="form-label" for="nouvelle-categorie">Nom</label>
                <input type="text" id="nouvelle-categorie" name="nom" maxlength="100" required class="form-input">
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-primary btn-full">Créer</button>
            </div>
        </form>
    </section>

    <div class="card-header">
        <h2 class="card-title">Catégories existantes</h2>
    </div>
    <?php if (!$categories): ?>
        <div class="empty-state">
            <p>Aucune catégorie n'a encore été créée.</p>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th scope="col">Nom</th>
                        <th scope="col">Événements liés</th>
                        <th scope="col">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($categories as $category): ?>
                        <tr>
                            <td>
                                <form method="post" action="/admin/categories/<?= (int) $category['id'] ?>" class="category-form">
                                    <?= \app\helpers\Csrf::field() ?>
                                    <label for="cat-nom-<?= (int) $category['id'] ?>" class="visually-hidden">Nom de catégorie</label>
                                    <input type="text" id="cat-nom-<?= (int) $category['id'] ?>" name="nom" maxlength="100" value="<?= e($category['nom']) ?>" required class="form-input" aria-label="Nom de la catégorie">
                                    <button type="submit" class="btn btn-secondary">Modifier</button>
                                </form>
                            </td>
                            <td><?= (int) $category['evenements'] ?></td>
                            <td>
                                <?php if ((int) $category['evenements'] === 0): ?>
                                    <form method="post" action="/admin/categories/<?= (int) $category['id'] ?>/delete" class="delete-form">
                                        <?= \app\helpers\Csrf::field() ?>
                                        <button type="submit" class="btn btn-danger" aria-label="Supprimer la catégorie <?= e($category['nom']) ?>">Supprimer</button>
                                    </form>
                                <?php else: ?>
                                    <span class="badge badge-warning">Suppression impossible : catégorie utilisée</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
