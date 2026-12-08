<div>
    <h1><?= htmlspecialchars($event['titre'], ENT_QUOTES, 'UTF-8') ?></h1>
    
    <p><strong>Catégorie :</strong> <?= htmlspecialchars($event['category_nom'] ?? '-', ENT_QUOTES, 'UTF-8') ?></p>
    <p><strong>Date :</strong> <?= htmlspecialchars($event['date_debut'], ENT_QUOTES, 'UTF-8') ?></p>
    <p><strong>Lieu :</strong> <?= htmlspecialchars($event['lieu'] ?? '-', ENT_QUOTES, 'UTF-8') ?></p>
    <p><strong>Capacité :</strong> <?= htmlspecialchars($event['capacite'], ENT_QUOTES, 'UTF-8') ?> places</p>
    <p><strong>Prix :</strong> <?= number_format($event['prix'], 0, ',', ' ') ?> Ar</p>
    <p><strong>Statut :</strong> <?= htmlspecialchars($event['statut'], ENT_QUOTES, 'UTF-8') ?></p>
    <p><strong>Places restantes :</strong> <?= max(0, $event['capacite'] - ($event['inscrits_count'] ?? 0)) ?></p>
    
    <?php if (!empty($event['description'])): ?>
        <div>
            <h2>Description</h2>
            <p><?= nl2br(htmlspecialchars($event['description'], ENT_QUOTES, 'UTF-8')) ?></p>
        </div>
    <?php endif; ?>
    
    <!-- Actions possibles selon le rôle -->
    <div>
        <a href="/events">Retour à la liste</a>
    </div>
</div>
