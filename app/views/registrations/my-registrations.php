<div class="card">
    <h1 class="card-title">Mes inscriptions</h1>

    <!-- Filtre statut -->
    <form method="GET" action="/my-registrations" class="form-group" style="margin-bottom: var(--espace-xl);">
        <div class="d-flex gap-m flex-wrap">
            <div style="flex: 1; min-width: 180px;">
                <label class="form-label" for="statut">Statut</label>
                <select id="statut" name="statut" class="form-select">
                    <option value="">Tous les statuts</option>
                    <option value="en_attente" <?= ($filters['statut'] ?? '') == 'en_attente' ? 'selected' : '' ?>>En attente</option>
                    <option value="confirmee" <?= ($filters['statut'] ?? '') == 'confirmee' ? 'selected' : '' ?>>Confirmée</option>
                    <option value="annulee" <?= ($filters['statut'] ?? '') == 'annulee' ? 'selected' : '' ?>>Annulée</option>
                </select>
            </div>
            <div class="d-flex align-items-end">
                <button type="submit" class="btn btn-primary">Filtrer</button>
                <a href="/my-registrations" class="btn btn-outline" style="margin-left: var(--espace-s);">Réinitialiser</a>
            </div>
        </div>
    </form>

    <?php if (empty($registrations)): ?>
        <div class="empty-state">
            <div class="empty-state-icon">📋</div>
            <p>Vous n'avez aucune inscription.</p>
            <div class="form-actions justify-center">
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
                        <div class="event-card-actions d-flex flex-column gap-s mt-auto pt-m">
                            <span class="badge badge-<?= $registration['statut'] === 'confirmee' ? 'success' : ($registration['statut'] === 'en_attente' ? 'warning' : 'danger') ?>">
                                <?= htmlspecialchars(ucfirst($registration['statut']), ENT_QUOTES, 'UTF-8') ?>
                            </span>
                            <?php if ($registration['statut'] !== 'annulee'): ?>
                                <a href="/registrations/<?= (int) $registration['id'] ?>/payments" class="btn btn-outline btn-full">Paiements</a>
                                <?php if ($registration['statut'] === 'en_attente'): ?>
                                    <a href="/registrations/<?= (int) $registration['id'] ?>/payments/create" class="btn btn-primary btn-full">Payer</a>
                                <?php endif; ?>
                                <form method="post" action="/events/<?= htmlspecialchars($registration['event_id'], ENT_QUOTES, 'UTF-8') ?>/cancel" class="d-inline">
                                    <?= \app\helpers\Csrf::field() ?>
                                    <button type="submit" class="btn btn-danger btn-full" onclick="return confirm('Annuler cette inscription ?')">Annuler l'inscription</button>
                                </form>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($pagination) && $pagination['total'] > 1): ?>
        <?php
        $query = array_filter([
            'statut' => $filters['statut'] ?? '',
        ], fn($v) => $v !== '');
        ?>
        <nav aria-label="Pagination" class="pagination">
            <p>Page <?= (int) $pagination['current'] ?> sur <?= (int) $pagination['total'] ?> — <?= (int) $pagination['total_items'] ?> inscription(s)</p>
            <?php if ($pagination['current'] > 1): ?>
                <a href="/my-registrations?<?= e(http_build_query($query + ['page' => $pagination['current'] - 1])) ?>" rel="prev">Précédent</a>
            <?php endif; ?>
            <?php if ($pagination['current'] < $pagination['total']): ?>
                <a href="/my-registrations?<?= e(http_build_query($query + ['page' => $pagination['current'] + 1])) ?>" rel="next">Suivant</a>
            <?php endif; ?>
        </nav>
    <?php endif; ?>
</div>