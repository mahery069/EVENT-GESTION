# Répartition équitable des tâches — Niveau 3, Partie 1
## Sécurité du compte et traçabilité

> Basé sur `Avancement_binome_niveau3_partie1.md` — État au 11/12/2026

---

## 📊 Résumé des tâches restantes

| Étape | Total tâches | Faites | Restantes |
|-------|--------------|--------|-----------|
| 1. Mot de passe oublié | 7 | 6 | **1** |
| 2. Vérification e-mail | 6 | 0 | **6** |
| 3. Journal actions sensibles | 7 | 4 | **3** |
| 4. Historique statuts inscriptions | 4 | 0 | **4** |
| 5. Tests de sécurité | 7 | 0 | **7** |
| 6. Jalon partie 1 | 4 | 0 | **4** |
| **TOTAL** | **35** | **10** | **25** |

---

## ⚖️ Répartition proposée (12–13 tâches chacun)

### 👤 ETU 1 — Sedra276 (Compte, Auth, Admin)
**Focus : Sécurité du compte, vérification email, interface admin journal**

| # | Tâche | Étape | Détail technique | Priorité |
|---|-------|-------|------------------|----------|
| 1 | **Limiter demandes reset MDP** | 1 | Ajouter quota (ex: 3/heure par email/IP) dans `AuthService::requestReset()`, table `password_resets` ou `login_attempts` | 🔴 Haute |
| 2 | **Champ `email_verified_at` + migration** | 2 | `ALTER TABLE users ADD COLUMN email_verified_at TEXT;` + seed | 🔴 Haute |
| 3 | **Envoi lien vérification à l'inscription** | 2 | `AuthService::sendVerificationEmail()` — réutiliser logique reset MDP (token hashé, expiration 24h) | 🔴 Haute |
| 4 | **Renvoi lien vérification** | 2 | Route `GET/POST /resend-verification` + vue + controller | 🟡 Moyenne |
| 5 | **Blocage actions si email non vérifié** | 2 | Middleware `VerifiedEmailMiddleware` : bloquer inscription événement + paiement ; autoriser consultation + connexion | 🔴 Haute |
| 6 | **Changement email : nouvelle adresse vérifiée avant swap** | 2 | `ProfileController::updateEmail()` → crée token, stocke `new_email` + `email_verification_token_hash`, valide avant commit | 🟡 Moyenne |
| 7 | **Ancienne adresse conservée jusqu'à confirmation** | 2 | Ne mettre à jour `users.email` qu'après clic lien vérification nouvelle adresse | 🟡 Moyenne |
| 8 | **Journaliser suppressions (logique + définitive)** | 3 | `AuditService::log()` dans `EventController::destroy()`, `TrashController::purge()`, `ParticipantController::destroy()` | 🟡 Moyenne |
| 9 | **Écran `/admin/journal` (admin only)** | 3 | `AdminController::journal()` + vue `admin/journal.php` — pagination, filtres (action, user, date), tri | 🔴 Haute |
| 10 | **Tests : jeton expiré / déjà utilisé / email inconnu / rate-limit / 403 journal** | 5 | Script de test manuel ou PHPUnit — documenter résultats dans avancement | 🟡 Moyenne |
| 11 | **README : section envoi emails (simulé → mails.log)** | 6 | Mettre à jour installation + comptes démo + méthode envoi | 🟢 Basse |
| 12 | **schema.sql / seed.sql à jour (nouvelles tables/colonnes)** | 6 | Régénérer depuis `database/init.php --reset` | 🟢 Basse |

**Total ETU 1 : 12 tâches**

---

### 👤 ETU 2 — mahery069 (Inscriptions, Métier, Historique, Démonstration)
**Focus : Historique statuts, transitions contrôlées, tests métier, jalon final**

| # | Tâche | Étape | Détail technique | Priorité |
|---|-------|-------|------------------|----------|
| 1 | **Table `registration_status_history`** | 4 | `CREATE TABLE registration_status_history (id, registration_id, old_status, new_status, changed_by_user_id, changed_at, reason)` + FK + index | 🔴 Haute |
| 2 | **Enregistrement auto à chaque changement statut** | 4 | Centraliser dans `RegistrationService::changeStatus(registrationId, newStatus, userId, reason)` — appeler depuis `PaymentService::updateRegistrationStatus()`, `RegistrationService::cancelRegistration()`, contrôleur admin | 🔴 Haute |
| 3 | **Affichage chronologique dans détail inscription** | 4 | `RegistrationController::show()` → passer `$history` à la vue `registrations/show.php` — tableau daté | 🟡 Moyenne |
| 4 | **Transitions autorisées contrôlées côté serveur** | 4 | `RegistrationPolicy::canTransition(old, new, userRole)` — matrix selon doc (en_attente→confirmée/annulée, confirmée→annulée, annulée→rien) | 🔴 Haute |
| 5 | **Journaliser demande + usage reset MDP** | 3 | `AuditService::log('password_reset_requested', ...)` + `password_reset_used` — dans `AuthController/Service` | 🟡 Moyenne |
| 6 | **Journaliser purge définitive corbeille** | 3 | `AuditService::log('event_purged', ...)` dans `TrashController::purge()` | 🟡 Moyenne |
| 7 | **Journaliser changements statut inscriptions** | 3 | Dans `RegistrationService::changeStatus()` → `AuditService::log('registration_status_changed', ...)` | 🟡 Moyenne |
| 8 | **Tests : transitions non autorisées / 403 / journal admin inaccessible** | 5 | Scénarios : participant tente confirmée→annulée, organisateur tente annulée→confirmée, etc. | 🟡 Moyenne |
| 9 | **Tests :Historique affiché / transitions bloquées / audit complet** | 5 | Vérifier chronologie, refus serveur, entrées audit_logs | 🟡 Moyenne |
| 10 | **Préparer démonstration jalon (3 fonctions)** | 6 | Script démo : 1) Reset MDP complet 2) Vérif email + blocage 3) Journal admin + historique inscription | 🔴 Haute |
| 11 | **README : installation, comptes démo, méthode emails** | 6 | Compléter section "Installation & Lancement" + "Comptes démo" | 🟢 Basse |
| 12 | **schema.sql / seed.sql à jour (registration_status_history)** | 6 | Régénérer + vérifier seed cohérent | 🟢 Basse |
| 13 | **Git propre : commits lisibles, pas de fichiers temporaires** | 6 | `git log --oneline` propre, `.gitignore` à jour | 🟢 Basse |

**Total ETU 2 : 13 tâches**

---

## 📅 Planning suggéré (2 semaines)

| Semaine | ETU 1 | ETU 2 |
|---------|-------|-------|
| **S1 (J1–J5)** | Tâches 1–5 (reset limit + email verification core) | Tâches 1–4 (table history + service + transitions + affichage) |
| **S1 (J6–J7)** | Tâches 6–7 (changement email) | Tâches 5–7 (audit intégration) |
| **S2 (J8–J10)** | Tâches 8–9 (journal admin UI) | Tâches 8–9 (tests sécurité métier) |
| **S2 (J11–J12)** | Tâches 10–12 (tests + docs + schema) | Tâches 10–13 (démo + docs + schema + git) |
| **S2 (J13–J14)** | **Relecture croisée + corrections + jalon** | **Relecture croisée + corrections + jalon** |

---

## 🔄 Points de synchronisation obligatoires

| Moment | Action |
|--------|--------|
| **Après S1** | Merge branches → vérifier `schema.sql` cohérent (ETU 1 ajoute `email_verified_at`, ETU 2 ajoute `registration_status_history`) |
| **Avant S2** | Relecture croisée du code : ETU 1 relit `RegistrationService/Policy`, ETU 2 relit `AuthService/VerifiedEmailMiddleware` |
| **J13** | Tests d'intégration complets (reset → vérif → inscription → paiement → journal → historique) |
| **J14** | Finalisation `README`, `schema.sql`, `seed.sql`, commit jalon |

---

## ✅ Definition of Done par tâche

- [ ] Code écrit + testé manlement (navigateur)
- [ ] Pas de régression sur l'existant (lancer scénarios niveau 2)
- [ ] `schema.sql` / `seed.sql` régénérés et validés (`php database/init.php --reset`)
- [ ] Commit atomique avec message clair (`feat:`, `fix:`, `test:`, `docs:`)
- [ ] Documentation dans `Avancement_binome_niveau3_partie1.md` mise à jour (cases cochées, date, auteur)

---

## 🤝 Règles de collaboration

1. **Branches** : `feat/etu1-<sujet>` / `feat/etu2-<sujet>` → PR vers `design`
2. **Pas de commit direct sur `design`** sans relecture
3. **Conflits `schema.sql`** : toujours régénérer depuis `database/init.php --reset` après merge
4. **IA** : noter chaque usage significatif dans la section "Usage de l'IA" du suivi
5. **Blocage** : signaler immédiatement (Discord/MP) — ne pas attendre la synchro hebdo

---

## 📝 Prochaines actions immédiates

- [ ] **ETU 1** : Créer branche `feat/etu1-reset-rate-limit` + implémenter quota reset MDP
- [ ] **ETU 2** : Créer branche `feat/etu2-registration-history-table` + migration SQL + modèle
- [ ] **Les deux** : Valider cette répartition (commentaire "OK" ou modifs) avant de commencer