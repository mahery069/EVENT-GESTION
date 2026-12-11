<div class="card">
    <h1 class="card-title"><?= e($title) ?></h1>

    <?php if ($errors): ?>
        <div class="flash flash-error">
            <p role="alert">Veuillez corriger les erreurs suivantes :</p>
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?= e($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="post" action="<?= e($action ?? '/events') ?>">
        <?= \app\helpers\Csrf::field() ?>
        <div class="form-group">
            <label class="form-label" for="titre">Titre *</label>
            <input type="text" id="titre" name="titre" maxlength="100" value="<?= e($event['titre'] ?? '') ?>" required class="form-input" <?= !empty($errors['titre']) ? 'aria-describedby="error-titre" aria-invalid="true"' : '' ?>>
            <?php if (!empty($errors['titre'])): ?><small id="error-titre" class="form-error" role="alert"><?= e($errors['titre']) ?></small><?php endif; ?>
        </div>
        <div class="form-group">
            <label class="form-label" for="description">Description</label>
            <textarea id="description" name="description" class="form-textarea" rows="4"><?= e($event['description'] ?? '') ?></textarea>
        </div>
        <div class="form-group">
            <label class="form-label" for="date_debut">Date et heure de début *</label>
            <input type="datetime-local" id="date_debut" name="date_debut" value="<?= e($event['date_debut'] ?? '') ?>" required class="form-input" <?= !empty($errors['date_debut']) ? 'aria-describedby="error-date_debut" aria-invalid="true"' : '' ?>>
            <?php if (!empty($errors['date_debut'])): ?><small id="error-date_debut" class="form-error" role="alert"><?= e($errors['date_debut']) ?></small><?php endif; ?>
        </div>
        <div class="form-group">
            <label class="form-label" for="lieu">Lieu</label>
            <input type="text" id="lieu" name="lieu" maxlength="255" value="<?= e($event['lieu'] ?? '') ?>" class="form-input">
        </div>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: var(--espace-m);">
            <div class="form-group">
                <label class="form-label" for="capacite">Capacité *</label>
                <input type="number" id="capacite" name="capacite" min="1" value="<?= e($event['capacite'] ?? '') ?>" required class="form-input" <?= !empty($errors['capacite']) ? 'aria-describedby="error-capacite" aria-invalid="true"' : '' ?>>
                <?php if (!empty($errors['capacite'])): ?><small id="error-capacite" class="form-error" role="alert"><?= e($errors['capacite']) ?></small><?php endif; ?>
            </div>
            <div class="form-group">
                <label class="form-label" for="prix">Prix (Ar) *</label>
                <input type="number" id="prix" name="prix" min="0" step="0.01" value="<?= e($event['prix'] ?? '') ?>" required class="form-input" <?= !empty($errors['prix']) ? 'aria-describedby="error-prix" aria-invalid="true"' : '' ?>>
                <?php if (!empty($errors['prix'])): ?><small id="error-prix" class="form-error" role="alert"><?= e($errors['prix']) ?></small><?php endif; ?>
            </div>
        </div>
        <div class="form-group">
            <label class="form-label" for="category_id">Catégorie *</label>
            <select id="category_id" name="category_id" required class="form-select" <?= !empty($errors['category_id']) ? 'aria-describedby="error-category_id" aria-invalid="true"' : '' ?>>
                <option value="">Sélectionner une catégorie</option>
                <?php foreach ($categories as $category): ?>
                    <option value="<?= e($category['id']) ?>" <?= ($event['category_id'] ?? '') == $category['id'] ? 'selected' : '' ?>>
                        <?= e($category['nom']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <?php if (!empty($errors['category_id'])): ?><small id="error-category_id" class="form-error" role="alert"><?= e($errors['category_id']) ?></small><?php endif; ?>
        </div>
        <div class="form-group">
            <label class="form-label" for="statut">Statut</label>
            <select id="statut" name="statut" class="form-select">
                <option value="brouillon" <?= ($event['statut'] ?? 'brouillon') === 'brouillon' ? 'selected' : '' ?>>Brouillon</option>
                <option value="publie" <?= ($event['statut'] ?? '') === 'publie' ? 'selected' : '' ?>>Publié</option>
                <option value="annule" <?= ($event['statut'] ?? '') === 'annule' ? 'selected' : '' ?>>Annulé</option>
            </select>
        </div>
        <div class="form-actions">
            <button type="submit" class="btn btn-primary btn-full">Enregistrer</button>
            <a href="/events" class="btn btn-outline">Annuler</a>
        </div>
    </form>
</div>