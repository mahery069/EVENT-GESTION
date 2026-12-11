# Règles de suppression logique et définitive

> Document généré pour le niveau 2 - Étape 5 : Suppression logique et suppression définitive

---

## Entités concernées par `deleted_at`

| Table | Colonne | Soft delete | Hard delete (admin) |
|-------|---------|-------------|---------------------|
| `events` | `deleted_at` | ✅ Oui | ✅ Via corbeille (`/trash`) |
| `participants` | `deleted_at` | ✅ Oui | ✅ Via corbeille (`/trash`) |
| `users` | `actif` (0/1) | ⚠️ Désactivation | ❌ Jamais (conserve audit) |
| `registrations` | `statut = 'annulee'` | ⚠️ Statut | ❌ Jamais (traçabilité) |
| `categories` | — | ❌ Non | ✅ Admin direct (si inutilisée) |

---

## Comportement par entité

### 1. Événements (`events`)

**Suppression logique (organisateur/responsable/admin) :**
- `UPDATE events SET deleted_at = datetime('now'), statut = 'annule' WHERE id = ?`
- L'événement disparaît des listes publiques (`WHERE deleted_at IS NULL`)
- L'organisateur le voit dans la corbeille (`/trash`)

**Règle données liées (inscriptions) :**
- **Blocage** : Impossible de supprimer (même logiquement) un événement qui a des inscriptions non annulées
- Vérification dans `EventController::destroy()` :
  ```php
  $inscrits = $this->registrationRepository->countByEvent($id);
  if ($inscrits > 0) {
      Flash::error("Impossible de supprimer : {$inscrits} inscription(s) active(s)");
      return;
  }
  ```
- L'organisateur doit d'abord annuler les inscriptions (ou attendre qu'elles soient annulées)

**Restauration (corbeille) :**
- `UPDATE events SET deleted_at = NULL, statut = 'brouillon' WHERE id = ?`
- Disponible pour organisateur (ses événements) + responsable/admin (tous)

**Suppression définitive (admin uniquement) :**
- `DELETE FROM events WHERE id = ?` (après purge corbeille)
- Cascade : lignes inscription, paiements, notifications supprimés via FK `ON DELETE CASCADE/RESTRICT`

---

### 2. Participants (`participants`)

**Suppression logique (organisateur/responsable/admin) :**
- `UPDATE participants SET deleted_at = datetime('now') WHERE id = ?`
- Le participant disparaît des listes, mais conserve ses inscriptions historiques

**Règle données liées (inscriptions) :**
- **Conservation** : Les inscriptions restent (`ON DELETE RESTRICT` sur `participant_id`)
- Le participant "supprimé" ne peut plus se connecter (user lié inchangé)
- L'admin voit le participant dans la corbeille avec son historique

**Restauration :**
- `UPDATE participants SET deleted_at = NULL WHERE id = ?`

**Suppression définitive (admin) :**
- `DELETE FROM participants WHERE id = ?` → échoue s'il a des inscriptions (FK RESTRICT)
- L'admin doit d'abord purger les inscriptions (impensable → donc jamais fait en pratique)

---

### 3. Utilisateurs (`users`)

**Pas de `deleted_at`** — utilisation du champ `actif` (0/1)

**Désactivation (admin) :**
- `UPDATE users SET actif = 0 WHERE id = ?`
- L'utilisateur ne peut plus se connecter (`AuthMiddleware` vérifie `actif = 1`)
- Session détruite, redirection `/login`

**Réactivation (admin) :**
- `UPDATE users SET actif = 1 WHERE id = ?`

**Suppression définitive : JAMAIS**
- Conservation pour audit_logs, traçabilité, historique paiements
- Rôle `administrateur` protégé (ne peut pas se désactiver soi-même)

---

### 4. Inscriptions (`registrations`)

**Pas de `deleted_at`** — utilisation du champ `statut`

**Annulation (participant/organisateur) :**
- `UPDATE registrations SET statut = 'annulee' WHERE id = ?`
- Places libérées pour l'événement
- Lignes (`registration_lines`) conservées (historique)
- Paiements existants conservés (remboursement géré hors système)

**Restauration : NON PRÉVUE**
- Une inscription annulée ne se "restaure" pas → nouvelle inscription nécessaire

---

### 5. Catégories (`categories`)

**Pas de soft delete**

**Suppression (admin) :**
- `DELETE FROM categories WHERE id = ?`
- **Blocage** si des événements y sont rattachés (`ON DELETE RESTRICT`)
- L'admin doit d'abord réaffecter ou supprimer les événements

---

## Corbeille (`/trash`)

| Rôle | Accès |
|------|-------|
| Organisateur | Ses événements + participants de ses événements |
| Responsable | Tous événements + tous participants |
| Administrateur | Tout + suppression définitive (purge) |

**Actions :**
- **Restaurer** : `UPDATE ... SET deleted_at = NULL ...`
- **Purger** (admin) : `DELETE FROM ... WHERE id = ...` (hard delete)

---

## Index et performance

```sql
-- Filtres automatiques dans tous les dépôts
WHERE deleted_at IS NULL

-- Index pour corbeille
CREATE INDEX IF NOT EXISTS idx_events_deleted ON events(deleted_at);
CREATE INDEX IF NOT EXISTS idx_participants_deleted ON participants(deleted_at);
```

---

## Justification des choix

| Choix | Justification |
|-------|---------------|
| `deleted_at` TEXT (ISO8601) | SQLite n'a pas de type DATE natif, TEXT triable lexicographiquement |
| `statut = 'annulee'` pour inscriptions | Plus sémantique qu'un `deleted_at` : on sait *pourquoi* |
| `actif` pour users | Standard auth, compatible "bannir" sans perdre l'historique |
| Blocage suppression événement si inscriptions | Évite orphelins, cohérence métier (places réservées) |
| Conservation lignes/paiements après annulation | Traçabilité comptable, remboursements possibles |
| Admin seul pour purge | Principe moindre privilège, audit trail |
| Pas de cascade delete sur users | Audit_logs, payments, notifications doivent rester lisibles |