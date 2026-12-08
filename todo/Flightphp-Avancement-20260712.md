# Suivi d'avancement du binôme

> Fichier à remplir au fil du projet et à rendre au format Markdown.
> Garder la structure telle quelle : remplacer uniquement les champs `…` et cocher les cases `[x]`.

## Identité du binôme

| Champ | Valeur |
|---|---|
| Membre 1 (nom, prénom) | Sedra276 |
| ETU 1 (numéro étudiant du membre 1) | 4141 |
| Membre 2 (nom, prénom) | mahery069 |
| ETU 2 (numéro étudiant du membre 2) | 4546 |
| Contexte choisi (gargote, papeterie, autre) | EventManager est une plateforme web de gestion et d'organisation d'evenements (conferences, formations, concerts, mariages,...). |
| Nom du projet | EventManager |
| Adresse du dépôt Git | https://github.com/mahery069/EVENT-GESTION.git |

**Légende des statuts :** `À faire` · `En cours` · `Terminé` · `Bloqué`

---

## Vue d'ensemble

| # | Étape | Statut | Date de fin |
|---|---|---|---|
| 1 | Organisation du binôme | En cours | … |
| 2 | Environnement installé | Termine | 07/12/2026 |
| 3 | Premier « Hello » avec Flight | Termine | 07/12/2026 |
| 4 | Cahier des charges lu et note de recherche commencée | En cours | … |
| 5 | Modèle de données et base SQLite | En cours | … |
| 6 | Première entité de bout en bout (clients) | En cours | … |
| 7 | Authentification et rôles | En cours | … |
| 8 | Maquettes et retours visuels | A faire | … |
| 9 | Jalon de fin de séance | A faire | … |

---

## Étape 1 : Organisation du binôme

- [x] Contexte et nom du projet choisis
- [x] Dépôt Git partagé créé, les deux membres y ont accès
- [x] `.gitignore` en place (au minimum `vendor/`)
- [ ] Règles de travail écrites (branches, messages de commit)

**Répartition du travail pour cette étape :** ETU 2 (mahery069) a cree le depot, ajoute le TODO partage et initialise Flight. ETU 1 (Sedra276) a prepare les tests et pris en charge les fichiers lies aux comptes. Le travail se fait sur une branche par fonctionnalite, fusionnee dans `dev` par pull request.

**Difficultés rencontrées :** …

---

## Étape 2 : Environnement

- [x] PHP installé (version : …)
- [x] Composer installé (version : …)
- [x] Extension `pdo_sqlite` présente (vérifiée avec `php -m`)
- [x] Environnement identique ou comparable chez les deux membres

**Difficultés rencontrées et solutions trouvées :** le dossier `vendor/` du projet de depart etait incomplet (erreur « Failed opening required … tracy/src/Tracy/functions.php »). Solution : supprimer `vendor/` puis relancer `composer install`.

---

## Étape 3 : Premier « Hello » avec Flight

- [x] FlightPHP installé
- [x] Une première route répond dans le navigateur
- [x] Choix de départ : ~~minimal~~ / squelette (barrer la mention inutile)
- [x] Le rôle de chaque dossier ou fichier principal est compris

**Explication, en 3 lignes, du chemin parcouru par une requête (navigateur, route, réponse) :**

Le navigateur envoie une requete (par exemple `GET /login`) au serveur PHP, qui execute `public/index.php`. Ce fichier charge l'autoload Composer, la configuration, les services et les routes, puis Flight compare l'adresse et la methode HTTP aux routes declarees. La route appelee execute son controleur, qui prepare les donnees et rend une vue : le HTML produit est renvoye au navigateur comme reponse.

---

## Étape 4 : Cahier des charges et note de recherche

- [x] Cahier des charges lu par les deux membres
- [x] Rôles et droits de chaque rôle définis (tableau ci-dessous)
- [x] Réponses aux pistes de recherche commencées

**Droits par rôle :** (Utilisateur = Participant ; Gestionnaire = Organisateur et Responsable)

| Action | Visiteur | Utilisateur | Gestionnaire | Administrateur |
|---|---|---|---|---|
| Consulter la liste et le detail des evenements publics | Oui | Oui | Oui | Oui |
| S'inscrire ou se connecter | Oui | Non | Non | Non |
| S'inscrire a un evenement | Non | Oui | Non | Non |
| Consulter ses propres inscriptions et paiements | Non | Oui | Non | Non |
| Creer un evenement | Non | Non | Oui (organisateur) | Oui |
| Modifier ou annuler un evenement | Non | Non | Oui (organisateur : les siens) | Oui (tous) |
| Gerer les inscriptions et paiements d'un evenement | Non | Non | Oui (organisateur : les siens) | Oui |
| Consulter le tableau de bord | Non | Non | Oui (responsable : global ; organisateur : ses evenements) | Oui |
| Gerer les categories | Non | Non | Non | Oui |
| Gerer les comptes et les roles | Non | Non | Non | Oui |

**Pistes de recherche traitées :**

| Piste | Réponse en 3 à 5 lignes | Source consultée |
|---|---|---|
| Comment stocker un mot de passe en securite ? | On ne stocke jamais le mot de passe en clair : on stocke son empreinte, calculee avec un algorithme lent et sale. En PHP, `password_hash` produit cette empreinte (salage automatique) et `password_verify` la compare a la saisie. Ainsi, une fuite de la base ne revele pas les mots de passe. | Manuel PHP : `password_hash` ; OWASP Cheat Sheet Series : Password Storage |
| Comment se proteger du CSRF dans un formulaire ? | Une page tierce peut faire envoyer un formulaire a un utilisateur connecte, a son insu. On genere un jeton aleatoire stocke en session, place dans chaque formulaire POST et verifie cote serveur avant tout traitement. Une requete sans le bon jeton est refusee. | OWASP Cheat Sheet Series : Cross-Site Request Forgery Prevention |
| Pagination cote client ou cote serveur ? | Cote serveur : la requete ne renvoie que la page demandee grace a `LIMIT` et `OFFSET`, au lieu de charger toutes les lignes. Le tri se limite a une liste blanche de colonnes pour eviter l'injection SQL par `ORDER BY`. | Documentation SQLite : SELECT, clause LIMIT |

---

## Étape 5 : Modèle de données et base SQLite

- [x] Attributs, types, clés et contraintes définis pour chaque entité
- [ ] Schéma du modèle dessiné (image ou fichier ajouté au dépôt)
- [x] Fichier `schema.sql` écrit
- [x] Fichier `seed.sql` avec des données de démonstration
- [x] Base SQLite créée à partir des scripts
- [x] Connexion PDO fonctionnelle

**Entités retenues et choix importants (clés, contraintes, suppression logique ou non) :**

Les entites sont `users`, `participants`, `audit_logs`, `categories`, `events`, `registrations`, `registration_lines` et `payments`, reparties en deux scripts (`schema_auth.sql` et `schema_events.sql`) pour que chaque membre travaille dans ses fichiers. Chaque table a une cle primaire auto-incrementee ; les cles etrangeres sont en `ON DELETE RESTRICT` (sauf les lignes d'inscription, supprimees avec leur inscription). Contraintes : e-mail `UNIQUE`, role et statuts en `CHECK`, capacite positive, prix positif ou nul, et `UNIQUE (participant, evenement)` pour empecher la double inscription. Suppression logique par la colonne `deleted_at` (evenements et participants) ; une inscription annulee passe au statut `annulee`. Les scripts sont executes dans l'ordre `schema_auth`, `schema_events`, `seed_auth`, `seed_events` par `database/init.php`, car les evenements dependent des comptes.

**Difficultés rencontrées :** …

---

## Étape 6 : Première entité de bout en bout (clients)

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Liste | [x] | 08/12/2026 | ETU 2 |
| Pagination | [x] | 08/12/2026 | ETU 2 |
| Détail | [ ] | … | … |
| Page 404 pour un identifiant inexistant | [ ] | … | … |
| Formulaire de création avec validation côté serveur | [ ] | … | … |
| Modification | [ ] | … | … |
| Suppression avec confirmation | [ ] | … | … |

**Choix techniques justifiés (organisation du code, gestion des erreurs, validation) :**

La premiere entite traitee de bout en bout est l'evenement, entite centrale d'EventManager (les participants jouent le role des clients du cahier). Le code est separe en trois couches : un depot (`EventRepository`) pour l'acces a la base, un controleur (`EventController`) qui lit et valide l'adresse, et une vue (`views/events/list.php`) qui affiche. La requete est preparee (protection contre l'injection SQL), la pagination se fait cote serveur avec `LIMIT` et `OFFSET`, et le tri est limite a une liste blanche de colonnes. Recherche, filtres (categorie, statut, periode) et page courante sont conserves dans l'adresse, et la vue prevoit l'etat « liste vide ».

---

## Étape 7 : Authentification et rôles

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Inscription | [x] | 08/12/2026 | ETU 1 |
| Connexion avec mot de passe haché | [x] | 08/12/2026 | ETU 1 |
| Déconnexion | [x] | 08/12/2026 | ETU 1 |
| Protection des pages selon le rôle | [ ] | … | … |
| Contrôle des droits sur chaque route | [ ] | … | … |

**Test de sécurité réalisé (exemple : changer l'identifiant dans l'adresse) et résultat :**

…

---

## Étape 8 : Maquettes et retours visuels

- [ ] Croquis ou maquettes des écrans principaux ajoutés au dépôt
- [ ] Messages de succès et d'erreur présents
- [ ] État « liste vide » présent
- [ ] Indicateur de chargement ou retour après une action

**Décisions de design prises (couleurs, polices, composants) :** …

---

## Étape 9 : Jalon de fin de séance

- [ ] Dépôt Git propre, avec un historique de commits lisible
- [ ] `README` expliquant comment installer et lancer le projet
- [ ] Base SQLite créée par script
- [ ] Liste des clients affichée depuis la base

**Adresse du dernier commit : …**

---

## Journal de séance

Une ligne par séance de travail.

| Date | Durée | Réalisé | Reste à faire | Blocages |
|---|---|---|---|---|
| 07/12/2026 | … | Depot, TODO partage, initialisation de Flight, scripts SQL des comptes et des evenements, jeux de demonstration | Service d'authentification | Dossier `vendor/` incomplet, resolu par une reinstallation |
| 07/12/2026 (soir) et 08/12/2026 (nuit) | … | Service d'authentification, limitation des tentatives, pages de connexion et d'inscription, reinitialisation du mot de passe, gabarit commun, liste paginee des evenements | Protection par role, detail, formulaires, suppression | … |
| 08/12/2026 (matin) | … | Correction du jeton CSRF | Fusion de la liste des evenements dans `dev` | … |

---

## Répartition globale du travail

| Membre | Principales contributions |
|---|---|
| Membre 1 | Schema et jeu de demonstration des comptes, `AuthService` (inscription, connexion, deconnexion, limitation des tentatives, mot de passe oublie), jeton CSRF, pages de connexion, d'inscription et gabarit commun |
| Membre 2 | Depot et initialisation de Flight, schema et jeu de demonstration des evenements, script `init.php`, liste paginee des evenements (depot, controleur, vue) |

---

## Bilan du binôme

**Points réussis :** …

**Difficultés principales du projet :** …

**Notions apprises sur les fondamentaux du web (routes, données envoyées, accès à la base) :** …

**Points à reprendre avec l'enseignant :** la premiere entite de bout en bout est « evenements » au lieu de « clients » : a faire valider.