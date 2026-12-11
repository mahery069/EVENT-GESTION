<section class="card">
    <h1 class="card-title">EventManager</h1>
    <p>
        Organisez et suivez vos événements : conférences, formations, concerts, mariages et séminaires.
        Consultez les événements à venir, inscrivez-vous et gérez vos paiements en un seul endroit.
    </p>

    <?php if (empty($user)): ?>
        <div class="form-actions">
            <a href="/login" class="btn btn-connexion">Se connecter</a>
            <a href="/register" class="btn btn-primary">Créer un compte</a>
        </div>
    <?php else: ?>
        <p>Bonjour <?= e($user['nom']) ?>.</p>
    <?php endif; ?>
</section>

<section class="card">
    <div class="card-header">
        <h2 class="card-title">Prochains événements</h2>
    </div>

    <?php if (empty($evenements)): ?>
        <div class="empty-state">
            <p>Aucun événement à venir pour le moment.</p>
        </div>
    <?php else: ?>
        <div class="events-grid">
            <?php foreach ($evenements as $ev): ?>
                <div class="event-card">
                    <div class="event-card-content">
                        <div class="event-card-date-badge">
                            <?= date('d', strtotime($ev['date_debut'])) ?>
                            <br>
                            <?= date('M', strtotime($ev['date_debut'])) ?>
                        </div>
                        <h3 class="event-card-title"><?= e($ev['titre']) ?></h3>
                        <p class="event-card-info">
                            <?= e(substr($ev['date_debut'], 0, 16)) ?>
                            <?php if (!empty($ev['lieu'])): ?> · <?= e($ev['lieu']) ?><?php endif; ?>
                        </p>
                        <p class="event-card-info">
                            <?= e($ev['categorie']) ?>
                        </p>
                        <p class="event-card-price">
                            <?= $ev['prix'] > 0 ? number_format((float) $ev['prix'], 0, ',', ' ') . ' Ar' : 'Gratuit' ?>
                        </p>
                        <div class="event-card-actions">
                            <a href="/events/<?= (int) $ev['id'] ?>" class="btn btn-primary btn-full">Je réserve ma place</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <div style="text-align: center; margin-top: var(--espace-l);">
            <a href="/events" class="btn btn-secondary">Voir tous les événements</a>
        </div>
    <?php endif; ?>
</section>