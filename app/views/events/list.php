<?php
$queryFilters = array_filter([
    'search' => $filters['search'] ?? '',
    'category_id' => $filters['category_id'] ?? '',
    'statut' => $filters['statut'] ?? '',
    'date_from' => $filters['date_from'] ?? '',
    'date_to' => $filters['date_to'] ?? '',
    'per_page' => $pagination['per_page'] ?? '',
], static function ($value) {
    return $value !== '';
});
$today = new DateTimeImmutable('today');
$tomorrow = $today->modify('+1 day');
$weekEnd = $today->modify('sunday this week');
$monthEnd = $today->modify('last day of this month');
$dateRanges = [
    'Aujourd hui' => [$today, $today->setTime(23, 59, 59)],
    'Demain' => [$tomorrow, $tomorrow->setTime(23, 59, 59)],
    'Cette semaine' => [$today, $weekEnd->setTime(23, 59, 59)],
    'Ce mois-ci' => [$today, $monthEnd->setTime(23, 59, 59)],
];
?>
<div class="event-layout">
    <aside class="event-sidebar" aria-label="Explorer les evenements">
        <section class="filter-panel">
            <h2>Explorer les evenements</h2>
            <ul class="filter-list">
                <li><a href="/events" <?= empty($filters['category_id']) ? 'aria-current="true"' : '' ?>>Toutes les categories</a></li>
                <?php foreach ($categories as $category): ?>
                    <li>
                        <a href="/events?<?= e(http_build_query(['category_id' => (int) $category['id']])) ?>"
                           <?= (string) ($filters['category_id'] ?? '') === (string) $category['id'] ? 'aria-current="true"' : '' ?>>
                            <?= e($category['nom']) ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </section>

        <section class="filter-panel">
            <h2>Trier par date</h2>
            <ul class="filter-list">
                <?php foreach ($dateRanges as $label => [$from, $to]): ?>
                    <li>
                        <a href="/events?<?= e(http_build_query(array_merge($queryFilters, [
                            'date_from' => $from->format('Y-m-d H:i:s'),
                            'date_to' => $to->format('Y-m-d H:i:s'),
                        ]))) ?>"><?= e($label) ?></a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </section>
    </aside>

    <section class="event-content" aria-labelledby="events-heading">
        <div class="event-toolbar">
            <h1 id="events-heading">Evenements</h1>
            <span><?= (int) ($pagination['total_items'] ?? 0) ?> resultat(s)</span>
        </div>

        <form class="filter-form" method="get" action="/events">
            <label for="event-search">Rechercher
                <input id="event-search" type="search" name="search" value="<?= e($filters['search'] ?? '') ?>" placeholder="Titre ou description">
            </label>
            <label for="event-category">Categorie
                <select id="event-category" name="category_id">
                    <option value="">Toutes</option>
                    <?php foreach ($categories as $category): ?>
                        <option value="<?= (int) $category['id'] ?>" <?= (string) ($filters['category_id'] ?? '') === (string) $category['id'] ? 'selected' : '' ?>>
                            <?= e($category['nom']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label for="event-status">Statut
                <select id="event-status" name="statut">
                    <option value="">Tous</option>
                    <?php foreach (['publie' => 'Ouvert', 'annule' => 'Annule', 'brouillon' => 'Brouillon'] as $value => $label): ?>
                        <option value="<?= e($value) ?>" <?= ($filters['statut'] ?? '') === $value ? 'selected' : '' ?>><?= e($label) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label for="date-from">A partir du
                <input id="date-from" type="datetime-local" data-filter-name="date_from" value="<?= e(isset($filters['date_from']) ? str_replace(' ', 'T', substr($filters['date_from'], 0, 16)) : '') ?>">
            </label>
            <label for="date-to">Jusqu au
                <input id="date-to" type="datetime-local" data-filter-name="date_to" value="<?= e(isset($filters['date_to']) ? str_replace(' ', 'T', substr($filters['date_to'], 0, 16)) : '') ?>">
            </label>
            <input type="hidden" name="date_from" value="<?= e($filters['date_from'] ?? '') ?>">
            <input type="hidden" name="date_to" value="<?= e($filters['date_to'] ?? '') ?>">
            <input type="hidden" name="sort" value="<?= e($sort['by'] ?? 'date_debut') ?>">
            <input type="hidden" name="order" value="<?= e($sort['order'] ?? 'ASC') ?>">
            <input type="hidden" name="per_page" value="<?= (int) ($pagination['per_page'] ?? 10) ?>">
            <button type="submit">Filtrer</button>
        </form>
        <script>
        document.querySelectorAll('.filter-form [data-filter-name]').forEach(function(input) {
            input.closest('form').addEventListener('submit', function() {
                const target = input.closest('form').querySelector('[name="' + input.dataset.filterName + '"]');
                target.value = input.value.replace('T', ' ') + (input.value.length === 16 ? ':00' : '');
            });
        });
        </script>

        <?php if (!$events): ?>
            <div class="empty-state" role="status">
                <strong>Aucun evenement trouve</strong>
                <p>Modifiez vos filtres ou revenez plus tard.</p>
            </div>
        <?php else: ?>
            <div class="event-grid">
                <?php foreach ($events as $event): ?>
                    <?php
                    $timestamp = strtotime((string) $event['date_debut']);
                    $day = $timestamp ? date('d', $timestamp) : '--';
                    $months = ['jan', 'fev', 'mar', 'avr', 'mai', 'jun', 'jul', 'aou', 'sep', 'oct', 'nov', 'dec'];
                    $month = $timestamp ? $months[(int) date('n', $timestamp) - 1] : '';
                    $eventQuery = http_build_query($queryFilters + [
                        'page' => $pagination['current'],
                        'sort' => $sort['by'],
                        'order' => $sort['order'],
                    ]);
                    ?>
                    <article class="event-card">
                        <a href="/events/<?= (int) $event['id'] ?>" aria-label="Voir <?= e($event['titre']) ?>">
                            <div class="event-cover" aria-hidden="true">
                                <span class="event-date"><strong><?= e($day) ?></strong><?= e($month) ?></span>
                            </div>
                        </a>
                        <div class="event-card-body">
                            <h2><a href="/events/<?= (int) $event['id'] ?>"><?= e($event['titre']) ?></a></h2>
                            <p><?= e($event['lieu'] ?? '-') ?> · <?= $timestamp ? e(date('H:i', $timestamp)) : e(substr((string) $event['date_debut'], 0, 16)) ?></p>
                            <p><?= e($event['category_nom'] ?? 'Sans categorie') ?></p>
                            <p class="event-price"><?= (float) $event['prix'] > 0 ? e(number_format((float) $event['prix'], 0, ',', ' ') . ' Ar') : 'Gratuit' ?></p>
                            <?php if (($event['statut'] ?? '') === 'publie'): ?>
                                <a class="button" href="/events/<?= (int) $event['id'] ?>">Je reserve ma place</a>
                            <?php else: ?>
                                <a class="button button-secondary" href="/events/<?= (int) $event['id'] ?>">Voir le detail</a>
                            <?php endif; ?>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>

            <?php
            $currentPage = (int) ($pagination['current'] ?? 1);
            $totalPages = max(1, (int) ($pagination['total'] ?? 1));
            ?>
            <?php if ($totalPages > 1): ?>
                <nav class="pagination" aria-label="Pagination">
                    <?php if ($currentPage > 1): ?>
                        <a href="/events?<?= e(http_build_query($queryFilters + ['page' => $currentPage - 1, 'sort' => $sort['by'], 'order' => $sort['order']])) ?>">Precedent</a>
                    <?php endif; ?>
                    <span aria-current="page">Page <?= $currentPage ?> sur <?= $totalPages ?></span>
                    <?php if ($currentPage < $totalPages): ?>
                        <a href="/events?<?= e(http_build_query($queryFilters + ['page' => $currentPage + 1, 'sort' => $sort['by'], 'order' => $sort['order']])) ?>">Suivant</a>
                    <?php endif; ?>
                </nav>
            <?php endif; ?>
        <?php endif; ?>
    </section>
</div>
