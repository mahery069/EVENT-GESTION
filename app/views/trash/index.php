<div class="card">
    <h1 class="card-title"><?= e($title) ?></h1>

    <?php if (empty($trashed_events)): ?>
        <div class="empty-state">
            <div class="empty-state-icon">🗑️</div>
            <p>Aucun événement dans la corbeille.</p>
        </div>
    <?php else: ?>
        <div class="events-grid">
            <?php foreach ($trashed_events as $event): ?>
                <div class="event-card">
                    <div class="event-card-content">
                        <div class="event-card-date-badge">
                            <?= date('d', strtotime($event['date_debut'])) ?>
                            <br>
                            <?= date('M', strtotime($event['date_debut'])) ?>
                        </div>
                        <h3 class="event-card-title"><?= e($event['titre']) ?></h3>
                        <p class="event-card-info">
                            <?= e(substr($event['date_debut'], 0, 16)) ?>
                            <?php if (!empty($event['lieu'])): ?> · <?= e($event['lieu']) ?><?php endif; ?>
                        </p>
                        <p class="event-card-info">
                            <?= e($event['categorie'] ?? '-') ?>
                        </p>
                        <p class="event-card-price">
                            <?= $event['prix'] > 0 ? number_format((float) $event['prix'], 0, ',', ' ') . ' Ar' : 'Gratuit' ?>
                        </p>
                        <p style="color: var(--erreur-texte); font-weight: 600; margin-bottom: var(--espace-m);">
                            Supprimé le <?= date('d/m/Y H:i', strtotime($event['deleted_at'])) ?>
                        </p>
                        <div class="event-card-actions d-flex flex-column gap-s">
                            <form method="post" action="/trash/<?= (int) $event['id'] ?>/restore" class="d-inline">
                                <?= \app\helpers\Csrf::field() ?>
                                <button type="submit" class="btn btn-secondary btn-full">Restaurer</button>
                            </form>
                            <form method="post" action="/trash/<?= (int) $event['id'] ?>/purge" class="d-inline" onsubmit="return confirm('Supprimer définitivement cet événement ? Cette action est irréversible.')">
                                <?= \app\helpers\Csrf::field() ?>
                                <button type="submit" class="btn btn-danger btn-full">Supprimer définitivement</button>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>