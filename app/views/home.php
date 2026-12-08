<section>
    <h1>EventManager</h1>
    <p>
        Organisez et suivez vos événements : conférences, formations, concerts, mariages et séminaires.
        Consultez les événements à venir, inscrivez-vous et gérez vos paiements en un seul endroit.
    </p>

    <?php if (empty($user)): ?>
        <p>
            <a href="/login">Se connecter</a> ·
            <a href="/register">Créer un compte</a>
        </p>
    <?php else: ?>
        <p>Bonjour <?= e($user['nom']) ?>.</p>
    <?php endif; ?>
</section>

<section>
    <h2>Prochains événements</h2>

    <?php if (empty($evenements)): ?>
        <p>Aucun événement à venir pour le moment.</p>
    <?php else: ?>
        <ul>
            <?php foreach ($evenements as $ev): ?>
                <li>
                    <a href="/events/<?= (int) $ev['id'] ?>"><?= e($ev['titre']) ?></a>
                    — <?= e(substr($ev['date_debut'], 0, 16)) ?>
                    <?php if (!empty($ev['lieu'])): ?>, <?= e($ev['lieu']) ?><?php endif; ?>
                    (<?= e($ev['categorie']) ?>)
                    <?= $ev['prix'] > 0 ? ' · ' . number_format((float) $ev['prix'], 0, ',', ' ') . ' Ar' : ' · Gratuit' ?>
                </li>
            <?php endforeach; ?>
        </ul>
        <p><a href="/events">Voir tous les événements</a></p>
    <?php endif; ?>
</section>