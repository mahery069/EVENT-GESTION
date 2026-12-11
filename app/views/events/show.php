<div class="card">
    <h1 class="card-title"><?= htmlspecialchars($event['titre'], ENT_QUOTES, 'UTF-8') ?></h1>
    
    <div class="event-card-info">
        <p><strong>Catégorie :</strong> <?= htmlspecialchars($event['category_nom'] ?? '-', ENT_QUOTES, 'UTF-8') ?></p>
        <p><strong>Date :</strong> <?= htmlspecialchars($event['date_debut'], ENT_QUOTES, 'UTF-8') ?></p>
        <p><strong>Lieu :</strong> <?= htmlspecialchars($event['lieu'] ?? '-', ENT_QUOTES, 'UTF-8') ?></p>
        <p><strong>Capacité :</strong> <?= htmlspecialchars($event['capacite'], ENT_QUOTES, 'UTF-8') ?> places</p>
        <p><strong>Prix :</strong> <span class="event-card-price"><?= number_format($event['prix'], 0, ',', ' ') ?> Ar</span></p>
        <p><strong>Statut :</strong> <span class="badge badge-info"><?= htmlspecialchars($event['statut'], ENT_QUOTES, 'UTF-8') ?></span></p>
        <p><strong>Places restantes :</strong> <?= max(0, $event['capacite'] - ($event['inscrits_count'] ?? 0)) ?></p>
    </div>
    
    <?php if (!empty($event['description'])): ?>
        <div class="card-header mt-l">
            <h2 class="card-title">Description</h2>
        </div>
        <p><?= nl2br(htmlspecialchars($event['description'], ENT_QUOTES, 'UTF-8')) ?></p>
    <?php endif; ?>
    
    <div class="form-actions">
        <form method="POST" action="/events/<?= htmlspecialchars($event['id'], ENT_QUOTES, 'UTF-8') ?>/register" class="d-inline">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token ?? '', ENT_QUOTES, 'UTF-8') ?>">
            <button type="submit" class="btn btn-primary">Réserver</button>
        </form>
        <a href="/events" class="btn btn-secondary">Retour à la liste</a>
    </div>
</div>
