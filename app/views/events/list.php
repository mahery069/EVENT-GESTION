<div>
    <h1>Événements</h1>
    
    <!-- Formulaire de recherche et filtres -->
    <form method="GET" action="/events">
        <div>
            <input type="text" 
                   name="search" 
                   placeholder="Rechercher..." 
                   value="<?= htmlspecialchars($filters['search'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
        </div>
        
        <div>
            <select name="category_id">
                <option value="">Toutes les catégories</option>
                <?php foreach ($categories as $category): ?>
                    <option value="<?= $category['id'] ?>" 
                            <?= (isset($filters['category_id']) && $filters['category_id'] == $category['id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($category['nom'], ENT_QUOTES, 'UTF-8') ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        
        <div>
            <select name="statut">
                <option value="">Tous les statuts</option>
                <option value="brouillon" <?= (isset($filters['statut']) && $filters['statut'] == 'brouillon') ? 'selected' : '' ?>>Brouillon</option>
                <option value="publie" <?= (isset($filters['statut']) && $filters['statut'] == 'publie') ? 'selected' : '' ?>>Publié</option>
                <option value="annule" <?= (isset($filters['statut']) && $filters['statut'] == 'annule') ? 'selected' : '' ?>>Annulé</option>
            </select>
        </div>
        
        <div>
            <input type="date" 
                   name="date_from" 
                   placeholder="Date début" 
                   value="<?= htmlspecialchars($filters['date_from'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
        </div>
        
        <div>
            <input type="date" 
                   name="date_to" 
                   placeholder="Date fin" 
                   value="<?= htmlspecialchars($filters['date_to'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
        </div>
        
        <button type="submit">Filtrer</button>
        <a href="/events">Réinitialiser</a>
    </form>
    
    <!-- Tableau des événements -->
    <?php if (empty($events)): ?>
        <div>
            <p>Aucun événement trouvé.</p>
        </div>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>
                        <a href="<?= buildUrl(['sort' => 'titre', 'order' => $sort['by'] === 'titre' && $sort['order'] === 'ASC' ? 'DESC' : 'ASC']) ?>">
                            Titre
                            <?= sortIcon('titre') ?>
                        </a>
                    </th>
                    <th>Catégorie</th>
                    <th>
                        <a href="<?= buildUrl(['sort' => 'date_debut', 'order' => $sort['by'] === 'date_debut' && $sort['order'] === 'ASC' ? 'DESC' : 'ASC']) ?>">
                            Date
                            <?= sortIcon('date_debut') ?>
                        </a>
                    </th>
                    <th>Lieu</th>
                    <th>
                        <a href="<?= buildUrl(['sort' => 'prix', 'order' => $sort['by'] === 'prix' && $sort['order'] === 'ASC' ? 'DESC' : 'ASC']) ?>">
                            Prix
                            <?= sortIcon('prix') ?>
                        </a>
                    </th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($events as $event): ?>
                    <tr>
                        <td>
                            <a href="/events/<?= $event['id'] ?>">
                                <?= htmlspecialchars($event['titre'], ENT_QUOTES, 'UTF-8') ?>
                            </a>
                        </td>
                        <td><?= htmlspecialchars($event['category_nom'] ?? '-', ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($event['date_debut'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($event['lieu'] ?? '-', ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= number_format($event['prix'], 0, ',', ' ') ?> Ar</td>
                        <td>
                            <span>
                                <?= htmlspecialchars($event['statut'], ENT_QUOTES, 'UTF-8') ?>
                            </span>
                        </td>
                        <td>
                            <a href="/events/<?= $event['id'] ?>">Voir</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        
        <!-- Pagination -->
        <?php if ($pagination['total'] > 1): ?>
            <div class="pagination">
                <?php if ($pagination['current'] > 1): ?>
                    <a href="<?= buildUrl(['page' => $pagination['current'] - 1]) ?>">« Précédent</a>
                <?php endif; ?>
                
                <?php for ($i = 1; $i <= $pagination['total']; $i++): ?>
                    <?php if ($i == $pagination['current']): ?>
                        <span class="current"><?= $i ?></span>
                    <?php elseif (abs($i - $pagination['current']) <= 2 || $i == 1 || $i == $pagination['total']): ?>
                        <a href="<?= buildUrl(['page' => $i]) ?>"><?= $i ?></a>
                    <?php elseif (abs($i - $pagination['current']) == 3): ?>
                        <span class="ellipsis">...</span>
                    <?php endif; ?>
                <?php endfor; ?>
                
                <?php if ($pagination['current'] < $pagination['total']): ?>
                    <a href="<?= buildUrl(['page' => $pagination['current'] + 1]) ?>">Suivant »</a>
                <?php endif; ?>
            </div>
            
            <p class="pagination-info">
                Affichage de <?= ($pagination['current'] - 1) * $pagination['per_page'] + 1 ?> 
                à <?= min($pagination['current'] * $pagination['per_page'], $pagination['total_items']) ?>
                sur <?= $pagination['total_items'] ?> événements
            </p>
        <?php endif; ?>
    <?php endif; ?>
</div>

<?php
// Fonction helper pour construire l'URL avec conservation des filtres
function buildUrl($params = []) {
    global $filters, $sort, $pagination;
    
    $query = array_merge($filters, [
        'sort' => $sort['by'],
        'order' => $sort['order'],
        'page' => $pagination['current'],
    ], $params);
    
    // Supprimer les valeurs vides
    $query = array_filter($query, fn($v) => $v !== '' && $v !== null);
    
    return '/events?' . http_build_query($query);
}

// Fonction helper pour l'icône de tri
function sortIcon($column) {
    global $sort;
    
    if ($sort['by'] !== $column) {
        return '⇅';
    }
    
    return $sort['order'] === 'ASC' ? '↑' : '↓';
}
?>
