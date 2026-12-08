<?php
$event = $event ?? [];
$errors = $errors ?? [];
$eventDate = isset($event['date_debut']) ? str_replace(' ', 'T', substr((string) $event['date_debut'], 0, 16)) : '';
$isEdit = !empty($event['id']);
?>
<section class="card form-card">
    <h1><?= e($title ?? ($isEdit ? 'Modifier un evenement' : 'Creer un evenement')) ?></h1>
    <form method="post" action="<?= $isEdit ? '/events/' . (int) $event['id'] : '/events' ?>">
        <?= \app\helpers\Csrf::field() ?>
        <div class="form-grid">
            <div class="field field-wide">
                <label for="event-title">Titre</label>
                <input id="event-title" type="text" name="titre" maxlength="150" value="<?= e($event['titre'] ?? '') ?>" required>
                <?php if (!empty($errors['titre'])): ?><small class="field-error" role="alert"><?= e($errors['titre']) ?></small><?php endif; ?>
            </div>
            <div class="field field-wide">
                <label for="event-description">Description</label>
                <textarea id="event-description" name="description"><?= e($event['description'] ?? '') ?></textarea>
                <?php if (!empty($errors['description'])): ?><small class="field-error" role="alert"><?= e($errors['description']) ?></small><?php endif; ?>
            </div>
            <div class="field">
                <label for="event-date">Date et heure</label>
                <input id="event-date" type="datetime-local" name="date_debut" value="<?= e($eventDate) ?>" required>
                <?php if (!empty($errors['date_debut'])): ?><small class="field-error" role="alert"><?= e($errors['date_debut']) ?></small><?php endif; ?>
            </div>
            <div class="field">
                <label for="event-place">Lieu</label>
                <input id="event-place" type="text" name="lieu" maxlength="200" value="<?= e($event['lieu'] ?? '') ?>">
                <?php if (!empty($errors['lieu'])): ?><small class="field-error" role="alert"><?= e($errors['lieu']) ?></small><?php endif; ?>
            </div>
            <div class="field">
                <label for="event-capacity">Capacite</label>
                <input id="event-capacity" type="number" name="capacite" min="1" value="<?= e($event['capacite'] ?? '') ?>" required>
                <?php if (!empty($errors['capacite'])): ?><small class="field-error" role="alert"><?= e($errors['capacite']) ?></small><?php endif; ?>
            </div>
            <div class="field">
                <label for="event-price">Prix (Ar)</label>
                <input id="event-price" type="number" name="prix" min="0" step="1" value="<?= e($event['prix'] ?? '0') ?>" required>
                <?php if (!empty($errors['prix'])): ?><small class="field-error" role="alert"><?= e($errors['prix']) ?></small><?php endif; ?>
            </div>
            <div class="field">
                <label for="event-category">Categorie</label>
                <select id="event-category" name="category_id" required>
                    <option value="">Choisir une categorie</option>
                    <?php foreach ($categories as $category): ?>
                        <option value="<?= (int) $category['id'] ?>" <?= (string) ($event['category_id'] ?? '') === (string) $category['id'] ? 'selected' : '' ?>>
                            <?= e($category['nom']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <?php if (!empty($errors['category_id'])): ?><small class="field-error" role="alert"><?= e($errors['category_id']) ?></small><?php endif; ?>
            </div>
            <div class="field">
                <label for="event-status">Statut</label>
                <select id="event-status" name="statut">
                    <?php foreach (['brouillon' => 'Brouillon', 'publie' => 'Ouvert', 'annule' => 'Annule'] as $value => $label): ?>
                        <option value="<?= e($value) ?>" <?= ($event['statut'] ?? 'brouillon') === $value ? 'selected' : '' ?>><?= e($label) ?></option>
                    <?php endforeach; ?>
                </select>
                <?php if (!empty($errors['statut'])): ?><small class="field-error" role="alert"><?= e($errors['statut']) ?></small><?php endif; ?>
            </div>
        </div>
        <div class="form-actions">
            <button type="submit"><?= $isEdit ? 'Enregistrer les modifications' : 'Creer l evenement' ?></button>
            <a class="button button-secondary" href="<?= $isEdit ? '/events/' . (int) $event['id'] : '/events' ?>">Annuler</a>
        </div>
    </form>
</section>
