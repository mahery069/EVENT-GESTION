<div class="card">
    <h1 class="card-title">Inscriptions</h1>

    <!-- Filtres -->
    <form method="GET" action="/registrations" class="form-group" style="margin-bottom: var(--espace-xl);">
        <div class="d-flex gap-m flex-wrap">
            <div style="flex: 1; min-width: 200px;">
                <label class="form-label" for="event_id">Événement</label>
                <select id="event_id" name="event_id" class="form-select">
                    <option value="">Tous les événements</option>
                    <?php foreach ($events as $event): ?>
                        <option value="<?= (int) $event['id'] ?>" <?= ($filters['event_id'] ?? '') == $event['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($event['titre'], ENT_QUOTES, 'UTF-8') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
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
                <a href="/registrations" class="btn btn-outline" style="margin-left: var(--espace-s);">Réinitialiser</a>
            </div>
        </div>
    </form>

    <?php if (empty($registrations)): ?>
        <div class="empty-state">
            <div class="empty-state-icon">📋</div>
            <p>Aucune inscription trouvée.</p>
            <div class="form-actions justify-center">
                <a href="/events" class="btn btn-primary">Voir les événements</a>
            </div>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th scope="col">Participant</th>
                        <th scope="col">Événement</th>
                        <th scope="col">Date</th>
                        <th scope="col">Lieu</th>
                        <th scope="col">Statut</th>
                        <th scope="col">Total</th>
                        <th scope="col">Inscrit le</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($registrations as $registration): ?>
                        <tr>
                            <td><?= htmlspecialchars($registration['participant_email'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td>
                                <a href="/events/<?= (int) $registration['event_id'] ?>" style="color: var(--rose); text-decoration: none; font-weight: 600;">
                                    <?= htmlspecialchars($registration['event_titre'], ENT_QUOTES, 'UTF-8') ?>
                                </a>
                            </td>
                            <td><?= date('d/m/Y H:i', strtotime($registration['event_date'])) ?></td>
                            <td><?= htmlspecialchars($registration['event_lieu'] ?? '-', ENT_QUOTES, 'UTF-8') ?></td>
                            <td>
                                <span class="badge badge-<?= $registration['statut'] === 'confirmee' ? 'success' : ($registration['statut'] === 'en_attente' ? 'warning' : 'danger') ?>">
                                    <?= htmlspecialchars(ucfirst($registration['statut']), ENT_QUOTES, 'UTF-8') ?>
                                </span>
                            </td>
                            <td><?= number_format($registration['total'], 0, ',', ' ') ?> Ar</td>
                            <td><?= date('d/m/Y H:i', strtotime($registration['date_creation'])) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>

    <?php if (!empty($pagination) && $pagination['total'] > 1): ?>
        <?php
        $query = array_filter([
            'event_id' => $filters['event_id'] ?? '',
            'statut' => $filters['statut'] ?? '',
        ], fn($v) => $v !== '');
        ?>
        <nav aria-label="Pagination" class="pagination">
            <p>Page <?= (int) $pagination['current'] ?> sur <?= (int) $pagination['total'] ?> — <?= (int) $pagination['total_items'] ?> inscription(s)</p>
            <?php if ($pagination['current'] > 1): ?>
                <a href="/registrations?<?= e(http_build_query($query + ['page' => $pagination['current'] - 1])) ?>" rel="prev">Précédent</a>
            <?php endif; ?>
            <?php if ($pagination['current'] < $pagination['total']): ?>
                <a href="/registrations?<?= e(http_build_query($query + ['page' => $pagination['current'] + 1])) ?>" rel="next">Suivant</a>
            <?php endif; ?>
        </nav>
    <?php endif; ?>
</div>