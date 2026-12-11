<div class="card">
    <h1 class="card-title">Gérer les comptes</h1>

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

    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th scope="col">Nom</th>
                    <th scope="col">E-mail</th>
                    <th scope="col">Rôle</th>
                    <th scope="col">Statut</th>
                    <th scope="col">Créé le</th>
                    <th scope="col">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $user): ?>
                    <tr>
                        <td><?= e($user['nom']) ?></td>
                        <td><?= e($user['email']) ?></td>
                        <td>
                            <?php if ((int) $user['id'] === $currentUserId): ?>
                                <span class="badge badge-info"><?= e(ucfirst($user['role'])) ?> (votre compte)</span>
                            <?php else: ?>
                                <form method="post" action="/admin/users/<?= (int) $user['id'] ?>/role" class="role-form">
                                    <?= \app\helpers\Csrf::field() ?>
                                    <label for="role-<?= (int) $user['id'] ?>" class="visually-hidden">Rôle de <?= e($user['nom']) ?></label>
                                    <select name="role" id="role-<?= (int) $user['id'] ?>" class="form-select" aria-label="Rôle de <?= e($user['nom']) ?>">
                                        <?php foreach ($roles as $role): ?>
                                            <option value="<?= e($role) ?>" <?= $user['role'] === $role ? 'selected' : '' ?>>
                                                <?= e(ucfirst($role)) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                    <button type="submit" class="btn btn-secondary">Modifier le rôle</button>
                                </form>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ((int) $user['actif'] === 1): ?>
                                <span class="badge badge-success">Actif</span>
                            <?php else: ?>
                                <span class="badge badge-danger">Désactivé</span>
                            <?php endif; ?>
                        </td>
                        <td><?= e($user['date_creation']) ?></td>
                        <td>
                            <?php if ((int) $user['id'] === $currentUserId): ?>
                                <span>Votre compte</span>
                            <?php elseif ((int) $user['actif'] === 1): ?>
                                <form method="post" action="/admin/users/<?= (int) $user['id'] ?>/disable" class="disable-form">
                                    <?= \app\helpers\Csrf::field() ?>
                                    <button type="submit" class="btn btn-danger" aria-label="Désactiver le compte de <?= e($user['nom']) ?>">Désactiver</button>
                                </form>
                            <?php else: ?>
                                <span>Compte indisponible</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
