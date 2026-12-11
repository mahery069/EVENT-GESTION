# Répartition équitable des tâches — Niveau 3, Partie 2
## Confort et robustesse

> Basé sur `Avancement_binome_niveau3_partie2.md` — État au 11/12/2026
> Contrainte : **~40 minutes** → tâches volontairement réduites à l'essentiel présentable.
> Adapter le vocabulaire du template au projet : « stock bas » → *places restantes faibles*, « commandes en retard » → *inscriptions en attente de paiement / événements à venir*.

---

## 📊 Résumé des tâches

| Étape | Total tâches | ETU 1 fait | ETU 2 fait | Commun |
|-------|--------------|------------|------------|--------|
| 1. Corbeille et restauration | 3 | — | 0/2 | 0/1 |
| 2. Alertes du tableau de bord | 4 | — | 0/3 | 0/1 |
| 3. Préférences de l'utilisateur | 4 | 0/3 | — | 0/1 |
| 4. Gestion de la perte de connexion | 4 | 0/3 | — | 0/1 |
| 5. Contrôle qualité final | 5 | 0/2 | 0/2 | 0/1 |
| 6. Jalon final + démonstration | 4 | — | 0/2 | 0/2 |
| **TOTAL** | **24** | **0/8** | **0/9** | **0/7** |

---

### 👤 ETU 1 — Sedra276 (Comptes, Préférences, Robustesse front)
**Focus : préférences utilisateur + langue, perte de connexion, droits des nouvelles routes**

| # | Tâche | Étape | Détail technique | Priorité | Statut |
|---|-------|-------|------------------|----------|--------|
| 1 | **Table `user_preferences`** | 3 | `user_id` FK, `langue` (fr/en), `notifications` (0/1) — `schema.sql` + `database/init.php --reset` | 🔴 Haute | ⬜ À faire |
| 2 | **Page préférences dans `/profile`** | 3 | Section langue + notifications, POST avec CSRF, sauvegarde serveur (`ProfileService`) | 🔴 Haute | ⬜ À faire |
| 3 | **Traduction minimale FR/EN** | 3 | Tableau de libellés ou `lang/fr.php` + `lang/en.php` — navbar, boutons principaux, messages flash | 🟡 Moyenne | ⬜ À faire |
| 4 | **Détection hors ligne + message clair** | 4 | JS `navigator.onLine` + `online`/`offline` events → bandeau « connexion perdue » | 🔴 Haute | ⬜ À faire |
| 5 | **Conserver la saisie + bouton réessayer** | 4 | `sessionStorage` sur les formulaires + bouton « Réessayer » après retour en ligne | 🟡 Moyenne | ⬜ À faire |
| 6 | **Anti-doublon au renvoi** | 4 | Vérifier côté serveur (unicité existante) + désactiver le bouton submit pendant l'envoi (JS) | 🟡 Moyenne | ⬜ À faire |
| 7 | **Droits routes nouvelles** | 5 | Tester 403 : `/admin/journal` non-admin, corbeille, préférences d'un autre user | 🔴 Haute | ⬜ À faire |
| 8 | **README : préférences + fonctions non finies** | 5/6 | Section préférences, méthode offline, liste honnête des limites | 🟢 Basse | ⬜ À faire |

**Total ETU 1 : 8 tâches — ⬜ 0/8 faites**

---

### 👤 ETU 2 — mahery069 (Métier, Dashboard, Corbeille, Démo)
**Focus : alertes dashboard, règle corbeille, tests métier, contrôle qualité, démo**

| # | Tâche | Étape | Détail technique | Priorité | Statut |
|---|-------|-------|------------------|----------|--------|
| 1 | **Règle restauration données liées** | 1 | Décider : restaurer un événement restaure-t-il ses inscriptions ? Implémenter + justifier dans le suivi | 🔴 Haute | ⬜ À faire |
| 2 | **Purge auto corbeille : décision** | 1 | Trancher la question du délai (ex. 30j) — implémenter ou justifier le refus | 🟡 Moyenne | ⬜ À faire |
| 3 | **Alerte places restantes faibles** | 2 | Seuil défini (ex. ≤20% capacité) — calcul SQL côté base, texte + icône + lien vers `/events?filter=...` | 🔴 Haute | ⬜ À faire |
| 4 | **Alerte inscriptions en attente** | 2 | Inscriptions `en_attente` > X jours — même présentation (texte + icône + lien) | 🟡 Moyenne | ⬜ À faire |
| 5 | **Vérifier alertes sur mobile + desktop** | 2 | Parcours principal relu sur les deux formats | 🟡 Moyenne | ⬜ À faire |
| 6 | **Tests métier restants** | 5 | Transition non autorisée (reste de la partie 1) + restauration/purge corbeille | 🔴 Haute | ⬜ À faire |
| 7 | **Contrôle qualité : secrets + base + parcours** | 5 | `git log -p` sans secret, `init.php --reset` propre, parcours mobile/desktop | 🟡 Moyenne | ⬜ À faire |
| 8 | **Script démo jalon (8 scénarios)** | 6 | Préparer la séquence des 8 démos du template + note de recherche complète | 🔴 Haute | ⬜ À faire |
| 9 | **Commit jalon + push** | 6 | `git log` propre, README final, schema/seed finaux, pousser la branche | 🔴 Haute | ⬜ À faire |

**Total ETU 2 : 9 tâches — ⬜ 0/9 faites**

---

## 🤝 Tâches communes (les deux)

| # | Tâche | Détail |
|---|-------|--------|
| C1 | **Règle données liées documentée** | Remplir la justification dans `Avancement_binome_niveau3_partie2.md` (étape 1) |
| C2 | **Relecture croisée** | ETU 1 relit le dashboard/alertes, ETU 2 relit préférences/offline |
| C3 | **Test intégration 40 min** | Enchaîner : prefs → langue → offline → alerte → corbeille → journal |
| C4 | **Remplir le suivi partie 2** | Cases, dates, « Réalisé par », justification, journal de séance, bilan final |
| C5 | **Démo réelle** | Jouer les 8 scénarios du jalon devant l'enseignant |

---

## 📅 Planning 40 minutes (suggestion)

| Horaire | ETU 1 | ETU 2 |
|---------|-------|-------|
| 0–10 min | Tâches 1-2 : table + page préférences | Tâches 1-2 : règle corbeille + décision purge |
| 10–20 min | Tâches 3-4 : traduction + détection offline | Tâches 3-4 : alertes places + inscriptions |
| 20–30 min | Tâches 5-6 : saisie conservée + anti-doublon | Tâche 5 + 6 : vérif mobile + tests métier |
| 30–40 min | Tâches 7-8 : droits routes + README | Tâches 7-9 : qualité + script démo + commit |
| **+5 min** | **Commun : C1-C5 (relecture, test intégré, suivi, démo)** | |

> Si le temps manque : priorité absolue = une alerte fonctionnelle (ETU 2 t3), préférences persistées (ETU 1 t1-2), offline banner (ETU 1 t4), et le suivi rempli (C4).

---

## ⚠️ Prérequis avant de commencer

- [ ] Partie 1 : merge du code ETU 2 (`registration_status_history`) — sinon l'historique des statuts manque à la démo
- [ ] Branche de travail propre (partir de `niveau3` ou `dev` à jour)
- [ ] `php database/init.php --reset` avant de coder (base propre)

---

## 📝 Rappel collaboration (identique partie 1)

1. Commits atomiques `feat:`/`fix:`/`docs:` — **chaque membre commit son périmètre**
2. `schema.sql`/`seed.sql` : régénérer via `php database/init.php --reset` après merge
3. Déclarer les usages IA significatifs dans « Usage de l'IA » du suivi partie 2
4. Signaler tout blocage immédiatement
