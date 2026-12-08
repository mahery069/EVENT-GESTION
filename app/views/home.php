<section class="home-hero">
    <h1>Les evenements qui vous rassemblent</h1>
    <p>
        Consultez les evenements a venir, reservez votre place et retrouvez vos inscriptions au meme endroit.
    </p>

    <?php if (empty($user)): ?>
        <a class="button button-login" href="/login">Se connecter</a>
        <a class="button button-secondary" href="/register">S'inscrire</a>
    <?php else: ?>
        <p>Bonjour <?= e($user['nom']) ?>.</p>
    <?php endif; ?>
</section>

<section aria-labelledby="upcoming-events-heading">
    <div class="event-toolbar">
        <h2 id="upcoming-events-heading">Prochains evenements</h2>
        <a class="button button-secondary" href="/events">Voir tous les evenements</a>
    </div>

    <?php if (empty($evenements)): ?>
        <div class="empty-state">
            <strong>Aucun evenement a venir</strong>
            <p>Revenez bientot pour decouvrir les prochains rendez-vous.</p>
        </div>
    <?php else: ?>
        <div class="event-grid">
            <?php foreach ($evenements as $ev): ?>
                <?php
                $eventTimestamp = strtotime((string) $ev['date_debut']);
                $eventDay = $eventTimestamp ? date('d', $eventTimestamp) : '--';
                $months = ['jan', 'fev', 'mar', 'avr', 'mai', 'jun', 'jul', 'aou', 'sep', 'oct', 'nov', 'dec'];
                $eventMonth = $eventTimestamp ? $months[(int) date('n', $eventTimestamp) - 1] : '';
                ?>
                <article class="event-card">
                    <a href="/events/<?= (int) $ev['id'] ?>" aria-label="Voir <?= e($ev['titre']) ?>">
                        <div class="event-cover" aria-hidden="true">
                            <span class="event-date"><strong><?= e($eventDay) ?></strong><?= e($eventMonth) ?></span>
                        </div>
                    </a>
                    <div class="event-card-body">
                        <h3><a href="/events/<?= (int) $ev['id'] ?>"><?= e($ev['titre']) ?></a></h3>
                        <p><?= e($ev['lieu'] ?? '') ?> · <?= $eventTimestamp ? e(date('H:i', $eventTimestamp)) : e(substr((string) $ev['date_debut'], 0, 16)) ?></p>
                        <p><?= e($ev['categorie']) ?></p>
                        <p class="event-price"><?= (float) $ev['prix'] > 0 ? e(number_format((float) $ev['prix'], 0, ',', ' ') . ' Ar') : 'Gratuit' ?></p>
                        <a class="button" href="/events/<?= (int) $ev['id'] ?>">Je reserve ma place</a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>