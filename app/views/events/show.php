<?php
$eventTimestamp = strtotime((string) $event['date_debut']);
$remainingPlaces = max(0, (int) $event['capacite'] - (int) ($event['inscrits_count'] ?? 0));
$isOpen = ($event['statut'] ?? '') === 'publie' && $remainingPlaces > 0;
$isFull = ($event['statut'] ?? '') === 'publie' && $remainingPlaces === 0;
?>
<section class="event-detail">
    <article class="event-detail-main">
        <div class="event-cover" aria-hidden="true"></div>
        <div class="event-detail-copy">
            <span class="status-badge<?= $isOpen ? '' : ' status-badge--closed' ?>">
                <?= $isOpen ? 'Ouvert' : ($isFull ? 'Complet' : e($event['statut'])) ?>
            </span>
            <h1><?= e($event['titre']) ?></h1>
            <p><strong>Categorie :</strong> <?= e($event['category_nom'] ?? '-') ?></p>
            <p><strong>Date :</strong> <?= e($event['date_debut']) ?></p>
            <p><strong>Lieu :</strong> <?= e($event['lieu'] ?? '-') ?></p>
            <p><strong>Capacite :</strong> <?= (int) $event['capacite'] ?> places</p>
            <p><strong>Places restantes :</strong> <?= $remainingPlaces ?></p>
            <?php if (!empty($event['description'])): ?>
                <section>
                    <h2>Description</h2>
                    <p><?= nl2br(e($event['description'])) ?></p>
                </section>
            <?php endif; ?>
            <a class="button button-secondary" href="/events">Retour aux evenements</a>
        </div>
    </article>
    <aside class="event-booking" aria-label="Reservation">
        <h2>Reservez votre place</h2>
        <p class="event-price"><?= (float) $event['prix'] > 0 ? e(number_format((float) $event['prix'], 0, ',', ' ') . ' Ar') : 'Gratuit' ?></p>
        <p><?= $remainingPlaces ?> place(s) restante(s)</p>
        <?php if ($isOpen): ?>
            <form method="post" action="/events/<?= (int) $event['id'] ?>/register">
                <?= \app\helpers\Csrf::field() ?>
                <div class="field">
                    <label for="ticket-type">Type de billet</label>
                    <select id="ticket-type" name="type_billet">
                        <option value="standard">Standard</option>
                        <option value="vip">VIP</option>
                        <option value="etudiant">Etudiant</option>
                    </select>
                </div>
                <div class="field">
                    <label for="ticket-quantity">Quantite</label>
                    <input id="ticket-quantity" type="number" name="quantite" value="1" min="1" max="<?= $remainingPlaces ?>" required>
                </div>
                <button type="submit">Je reserve ma place</button>
            </form>
        <?php else: ?>
            <span class="status-badge status-badge--closed"><?= $isFull ? 'Complet' : 'Inscriptions fermees' ?></span>
        <?php endif; ?>
    </aside>
</section>
