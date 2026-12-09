<div class="card">
    <h1 class="card-title">Mes inscriptions</h1>
    
    <?php if (empty($registrations)): ?>
        <div class="empty-state">
            <div class="empty-state-icon">📋</div>
            <p>Vous n'avez aucune inscription.</p>
            <div class="form-actions" style="justify-content: center;">
                <a href="/events" class="btn btn-primary">Voir les événements</a>
            </div>
        </div>
    <?php else: ?>
        <div class="events-grid">
            <?php foreach ($registrations as $registration): ?>
                <div class="event-card">
                    <div class="event-card-content">
                        <div class="event-card-date-badge">
                            <?= date('d', strtotime($registration['event_date'])) ?>
                            <br>
                            <?= date('M', strtotime($registration['event_date'])) ?>
                        </div>
                        <h3 class="event-card-title">
                            <a href="/events/<?= htmlspecialchars($registration['event_id'], ENT_QUOTES, 'UTF-8') ?>" style="color: var(--rose); text-decoration: none;">
                                <?= htmlspecialchars($registration['event_titre'], ENT_QUOTES, 'UTF-8') ?>
                            </a>
                        </h3>
                        <div class="event-card-info">
                            <p><?= htmlspecialchars($registration['event_lieu'] ?? '-', ENT_QUOTES, 'UTF-8') ?></p>
                            <p><?= htmlspecialchars($registration['category_nom'] ?? '-', ENT_QUOTES, 'UTF-8') ?></p>
                        </div>
                        <div class="event-card-price">
                            <?= number_format($registration['event_prix'], 0, ',', ' ') ?> Ar
                        </div>
                        <div class="event-card-actions" style="margin-top: auto; padding-top: var(--espace-m);">
                            <span class="badge badge-info"><?= htmlspecialchars($registration['statut'], ENT_QUOTES, 'UTF-8') ?></span>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
