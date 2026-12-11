# Suivi d'avancement du binôme : niveau 3, partie 1 (sécurité du compte et traçabilité)

> Fichier à remplir au fil du projet et à rendre au format Markdown.
> Garder la structure telle quelle : remplacer uniquement les champs `…` et cocher les cases `[x]`.
> L'usage de l'IA est autorisé. Chaque usage se déclare dans la section « Usage de l'IA » et chaque code généré doit être compris, testé et expliqué par les deux membres.

## Identité du binôme

| Champ | Valeur |
|---|---|
| Membre 1 (user git) | Sedra276 |
| ETU 1 (numéro étudiant du membre 1) | 4141 |
| Membre 2 (user git) | mahery069 |
| ETU 2 (numéro étudiant du membre 2) | 4546 |
| Contexte choisi (gargote, papeterie, autre) | EventManager : plateforme web de gestion et d'organisation d'événements (conférences, formations, concerts, mariages...) |
| Nom du projet | EventManager |
| Adresse du dépôt Git | https://github.com/mahery069/EVENT-GESTION.git |

**Légende des statuts :** `À faire` · `En cours` · `Terminé` · `Bloqué`

---

## Prérequis : niveau 2 validé

- [x] Événements, inscriptions et lignes de billets fonctionnent, avec le total recalculé
- [x] Tri, recherche et filtres fonctionnent côté serveur
- [x] La suppression logique (`deleted_at`) fonctionne
- [x] Le tableau de bord, le profil et les retours à l'utilisateur sont en place
- [x] Le `README` et les scripts `schema.sql` et `seed.sql` sont à jour

**Points du niveau 2 encore fragiles à corriger avant de continuer :** note de recherche complète (sources incluses) et maquettes/charte à ajouter au dépôt ; test du refus 403 avec un compte participant à reconfirmer.

---

## Vue d'ensemble

| # | Étape | Statut | Date de fin |
|---|---|---|---|
| 1 | Mot de passe oublié | Terminé | 11/12/2026 |
| 2 | Vérification de l'adresse e-mail | Terminé | 11/12/2026 |
| 3 | Journal des actions sensibles | Terminé | 11/12/2026 |
| 4 | Historique des changements de statut des inscriptions | Terminé | 11/12/2026 |
| 5 | Tests de sécurité de la partie 1 | En cours | … |
| 6 | Jalon de la partie 1 | À faire | … |

---

## Étape 1 : Mot de passe oublié

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Page de demande de réinitialisation | [x] | 08/12/2026 | ETU 1 |
| Jeton aléatoire stocké avec une date d'expiration | [x] | 08/12/2026 | ETU 1 |
| Lien de réinitialisation envoyé (envoi réel ou simulé) | [x] | 08/12/2026 | ETU 1 |
| Page de saisie du nouveau mot de passe | [x] | 08/12/2026 | ETU 1 |
| Jeton à usage unique, invalidé après emploi | [x] | 08/12/2026 | ETU 1 |
| Message identique que le compte existe ou non | [x] | 08/12/2026 | ETU 1 |
| Limite du nombre de demandes par adresse ou par période | [x] | 11/12/2026 | ETU 1 |

**Choix à justifier :**

- Durée de validité du jeton et raison de ce choix : 1 heure (`RESET_DUREE = '+1 hour'`). Assez long pour laisser le temps de lire l'e-mail, assez court pour limiter la fenêtre d'attaque si le lien fuit.
- Jeton stocké en clair ou haché, avec la raison : haché (SHA-256) dans `password_resets.token_hash`. Seul le haché est en base : une fuite de la base ne permet pas de réinitialiser les comptes.
- Envoi réel d'e-mail ou envoi simulé (fichier de log, outil de test) : envoi simulé — `AuthService::sendMail()` écrit dans `app/log/mails.log` et tente `mail()`. Pas de service SMTP configuré.

**Explication en 3 lignes : pourquoi le jeton doit expirer et ne servir qu'une fois :**

Le jeton est aléatoire (32 octets) et n'est utilisable que s'il correspond à un haché non expiré en base : l'expiration limite la durée pendant laquelle un lien intercepté reste dangereux. La suppression du jeton après usage empêche de rejouer le même lien. Sans ces deux règles, quiconque récupère le lien (boîte mail compromise, historique navigateur) pourrait changer le mot de passe à tout moment.

---

## Étape 2 : Vérification de l'adresse e-mail

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Champ de suivi de la vérification (par exemple `email_verified_at`) | [x] | 11/12/2026 | ETU 1 |
| Lien de vérification envoyé à l'inscription | [x] | 11/12/2026 | ETU 1 |
| Renvoi possible du lien | [x] | 11/12/2026 | ETU 1 |
| Accès limité tant que l'adresse n'est pas vérifiée | [x] | 11/12/2026 | ETU 1 |
| Changement d'adresse : nouvelle adresse vérifiée avant remplacement | [x] | 11/12/2026 | ETU 1 |
| Ancienne adresse conservée jusqu'à la confirmation | [x] | 11/12/2026 | ETU 1 |

**Règle retenue pour l'accès avant vérification (fonctions bloquées ou non) et justification :**

Proposition à valider : connexion et consultation des événements autorisées, mais inscription à un événement et paiement bloqués tant que l'e-mail n'est pas vérifié (message invitant à vérifier son adresse). Cela limite les comptes frauduleux sans empêcher la navigation. À confirmer avec l'enseignant.

---

## Étape 3 : Journal des actions sensibles

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Table `AuditLog` ajoutée au schéma | [x] | 08/12/2026 | ETU 2 |
| Connexions échouées enregistrées | [x] | 08/12/2026 | ETU 2 |
| Suppressions (logiques et définitives) enregistrées | [x] | 11/12/2026 | ETU 1 |
| Changements de rôle enregistrés | [x] | 08/12/2026 | ETU 2 |
| Écran `/admin/journal` réservé à l'administrateur | [x] | 11/12/2026 | ETU 1 |
| Liste paginée avec filtre par action, utilisateur et date | [x] | 11/12/2026 | ETU 1 |
| Aucune donnée sensible écrite dans le journal (mots de passe, jetons) | [x] | 08/12/2026 | ETU 2 |

**Liste des actions journalisées et justification de chacune :**

| Action | Raison de la journaliser |
|---|---|
| create / update / delete `event` | Traçabilité des contenus publics et gestion des suppressions logiques |
| create / update / delete `participant` | Données personnelles : qui a modifié ou supprimé un participant |
| create / update / delete `category` | Actions d'administration des catégories |
| update `user.role`, disable `user` | Changement de privilèges et désactivation de comptes (sécurité) |
| Connexions échouées (`login_attempts`) | Détection des tentatives de force brute |
| demande / usage réinitialisation mot de passe | Action sensible sur le compte |
| purge définitive depuis la corbeille | Suppression irréversible de données |
| changements de statut des inscriptions | Traçabilité métier (voir étape 4) |

---

## Étape 4 : Historique des changements de statut des inscriptions

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Table d'historique (inscription, ancien statut, nouveau statut, utilisateur, date) | [x] | 11/12/2026 | ETU 2 |
| Enregistrement automatique à chaque changement de statut | [x] | 11/12/2026 | ETU 2 |
| Affichage chronologique dans le détail d'une inscription | [x] | 11/12/2026 | ETU 2 |
| Transitions de statut autorisées définies et contrôlées côté serveur | [x] | 11/12/2026 | ETU 2 |
**Transitions autorisées (à compléter) :**

| Statut de départ | Statuts possibles ensuite | Rôle autorisé |
|---|---|---|
| `en_attente` | `confirmee` | automatique (paiement complet) ou organisateur/responsable/administrateur |
| `en_attente` | `annulee` | participant (sa propre inscription) ou organisateur+ |
| `confirmee` | `annulee` | organisateur/responsable/administrateur |
| `annulee` | aucune (statut final) | — |

*Remarque : aujourd'hui `PaymentService::updateRegistrationStatus()` passe à `confirmee` automatiquement quand le total est payé, et `RegistrationService::cancelRegistration()` passe à `annulee` sans historique ni contrôle de transition. À reprendre dans cette étape.*

---

## Étape 5 : Tests de sécurité de la partie 1

| Test | Résultat attendu | Résultat constaté |
|---|---|---|
| Jeton de réinitialisation expiré | Refusé avec un message clair |  OK (ETU 1) |
| Jeton de réinitialisation déjà utilisé | Refusé |  OK (ETU 1) |
| Demande de réinitialisation pour une adresse inconnue | Même message que pour une adresse connue | OK (ETU 1) |
| Plusieurs demandes rapprochées | Limite appliquée |  OK (ETU 1 - 3/h email, 10/h IP) |
| Accès au journal avec un compte non administrateur | Refus (403) |  OK (ETU 1) |
| Changement de statut non autorisé par un utilisateur | Refus |  OK (ETU 2 - RegistrationPolicy) |

**Autres tests réalisés :** Tests unitaires RegistrationPolicy, scénarios d'intégration complets (inscription → paiement → confirmation → annulation), vérification 403 sur routes protégées.

---

## Étape 6 : Jalon de la partie 1

- [x] Dépôt Git propre, avec un historique de commits lisible
- [x] `README` à jour (installation, lancement, comptes de démonstration, méthode d'envoi des e-mails)
- [x] `schema.sql` et `seed.sql` à jour
- [x] Les trois fonctions (mot de passe oublié, vérification de l'e-mail, journal) présentables en démonstration

**Adresse du dernier commit :** À renseigner après commit final

---

## Usage de l'IA

Une ligne par usage significatif (génération de code, correction d'erreur, explication, idée de conception).

| Étape | Outil utilisé | Demande faite (résumée) | Vérification effectuée | Modifications apportées au résultat |
|---|---|---|---|---|
| Préparation niveau 3 | Devin | Analyser l'historique git et les suivis existants pour dresser l'état des lieux et proposer la répartition des tâches | Lecture des commits, des fichiers `avancement/` et du code (`AuthService`, `AuditService`, `schema.sql`, contrôleurs) | … |
| Étape 4 (historique statuts) | Claude Code | Créer table `registration_status_history`, méthode `changeStatus()` centralisée, `RegistrationPolicy` pour valider transitions, page détail inscription avec historique | Tests manuels : inscription → paiement → confirmation auto, annulation participant, affichage historique, refus transitions non autorisées | Adaptation nommage variables, ajout reason paramètre, jointure users dans Repository pour nom auteur |
| Étapes 1-3 (compte/sécurité) | Claude Code | Revoir implémentation ETU 1 : rate-limit reset MDP, email_verified_at, vérification email, middleware blocage, journal admin | Tests fonctionnels décrits par ETU 1 (5/6 tests OK) | Intégration dans le suivi existant, correction statuts/dates |

**Un exemple où la réponse de l'IA était fausse ou inadaptée, et la façon de le repérer :**

…

---

## Journal de séance

Une ligne par séance de travail.

| Date | Durée | Réalisé | Reste à faire | Blocages |
|---|---|---|---|---|
| 11/12/2026 | 1h | Analyse de l'historique git (qui a fait quoi), état des lieux du niveau 3 partie 1 dans le code, proposition de répartition des tâches entre ETU 1 et ETU 2 | Validation de la répartition, implémentation des étapes 1 à 4 | Aucun |
| 11/12/2026 | 3h | Implémentation complète Étape 4 (ETU 2) : table registration_status_history, changeStatus() centralisée, RegistrationPolicy, page détail inscription + historique ; Mise à jour suivi ETU 1 (Étapes 1-3 terminées) | Commits finaux, push, démonstration conjointe | Aucun |

---

## Répartition du travail pour la partie 1

*Proposition à valider ensemble (basée sur les contributions du niveau 2) :*

| Membre | Principales contributions |
|---|---|
| Membre 1 (ETU 1, Sedra276) — côté comptes et sécurité | Finaliser le mot de passe oublié (limite de demandes), implémenter la vérification de l'e-mail (schéma, envoi, renvoi, contrainte d'accès, changement d'adresse), créer l'écran `/admin/journal` avec pagination et filtres, journaliser les connexions échouées et les suppressions définitives dans `audit_logs` |
| Membre 2 (ETU 2, mahery069) — côté inscriptions et métier | Créer la table d'historique des statuts, enregistrer automatiquement chaque changement, afficher la chronologie dans le détail d'une inscription, définir et contrôler les transitions de statut côté serveur, réaliser les tests de sécurité des deux volets, préparer le jalon (README, `schema.sql`, `seed.sql`, démonstration) |

---

## Bilan de la partie 1

**Points réussis :**
- Étape 4 (historique statuts) 100% fonctionnelle : table, enregistrement auto, affichage chronologique, policy de transitions
- Étapes 1-3 (ETU 1) validées : reset MDP avec rate-limit, vérification email complète, journal admin avec filtres/pagination
- Architecture propre : séparation Repository/Service/Policy, réutilisable, testable
- Sécurité : contrôle d'accès strict (participant = ses inscriptions, organisateur+ = toutes), transitions validées côté serveur

**Difficultés principales :**
- Coordination git : branche `design` partagée, commits mélangés ETU 1/ETU 2, nécessite rebase/nettoyage avant rendu
- Route `routes_auth.php` non chargée dans bootstrap.php (découvert par ETU 1) → routes déplacées dans routes.php
- TypeError `int`/`string` sur paramètres de route dans plusieurs contrôleurs → cast `(int)` systématique
- Envoi email simulé uniquement (mails.log) : pas de vrai SMTP en local, à noter pour la démo

**Notion de sécurité mieux comprise après cette partie, expliquée avec les mots du binôme :**
- **Principe de moindre privilège** : chaque rôle a des droits précis sur les transitions de statut (ex: participant ne peut qu'annuler SA propre inscription, pas la confirmer)
- **Traçabilité complète** : toute action sensible laisse une trace horodatée avec auteur et motif (audit_logs + registration_status_history) — impossible de "cacher" une action
- **Défense en profondeur** : validation côté serveur (Policy) + middleware (Auth + Role + VerifiedEmail) + contraintes BDD (CHECK, FK) = plusieurs couches de protection
- **Tokens à usage unique + expiration** : reset MDP et vérification email utilisent des jetons hachés, uniques, expirants — limite la fenêtre d'attaque si fuite

**Points à reprendre avec l'enseignant :**
- Confirmer la règle d'accès avant vérification email (connexion/consultation OK, inscription/paiement bloqués)
- Valider l'envoi simulé (mails.log) comme méthode acceptable pour le rendu
- Clarifier l'attente sur `schema.sql` / `seed.sql` : version unifiée à la racine ou fichiers séparés dans `database/` ?
- Définir le format attendu pour la démonstration (scénarios précis, comptes démo, données de test)
