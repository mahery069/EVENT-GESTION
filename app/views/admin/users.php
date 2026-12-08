<h1>Gerer les comptes</h1>

<?php if (!empty($message)): ?>
    <p class="flash-success" role="status"><?= e($message) ?></p>
<?php endif; ?>
<?php if (!empty($error)): ?>
    <p class="flash-error" role="alert"><?= e($error) ?></p>
<?php endif; ?>

<div class="table-wrap">
<table>
    <thead>
        <tr>
            <th>Nom</th>
            <th>E-mail</th>
            <th>Role</th>
            <th>Statut</th>
            <th>Cree le</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($users as $user): ?>
            <tr>
                <td><?= e($user['nom']) ?></td>
                <td><?= e($user['email']) ?></td>
                <td>
                    <?php if ((int) $user['id'] === $currentUserId): ?>
                        <?= e(ucfirst($user['role'])) ?> (votre compte)
                    <?php else: ?>
                        <form method="post" action="/admin/users/<?= (int) $user['id'] ?>/role">
                            <?= \app\helpers\Csrf::field() ?>
                            <label>
                                <span class="visually-hidden">Role de <?= e($user['nom']) ?></span>
                                <select name="role">
                                    <?php foreach ($roles as $role): ?>
                                        <option value="<?= e($role) ?>" <?= $user['role'] === $role ? 'selected' : '' ?>>
                                            <?= e(ucfirst($role)) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </label>
                            <button type="submit">Modifier le role</button>
                        </form>
                    <?php endif; ?>
                </td>
                <td><span class="status-badge<?= (int) $user['actif'] === 1 ? '' : ' status-badge--closed' ?>"><?= (int) $user['actif'] === 1 ? 'Actif' : 'Desactive' ?></span></td>
                <td><?= e($user['date_creation']) ?></td>
                <td>
                    <?php if ((int) $user['id'] === $currentUserId): ?>
                        <span>Votre compte</span>
                    <?php elseif ((int) $user['actif'] === 1): ?>
                        <form method="post" action="/admin/users/<?= (int) $user['id'] ?>/disable">
                            <?= \app\helpers\Csrf::field() ?>
                            <button type="submit">Desactiver</button>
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
