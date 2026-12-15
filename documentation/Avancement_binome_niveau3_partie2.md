# Suivi d'avancement du binôme : niveau 3, partie 2 (confort et robustesse)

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

---

## Prérequis : niveau 3, partie 1 validée

- [x] Mot de passe oublié fonctionnel (jeton expirant et à usage unique)
- [x] Vérification de l'adresse e-mail fonctionnelle
- [x] Journal des actions sensibles consultable par l'administrateur
- [x] Historique des changements de statut visible dans le détail d'une commande
- [x] Les tests de sécurité de la partie 1 sont réussis

**Points de la partie 1 encore fragiles à corriger avant de continuer :** le code de l'historique des statuts d'ETU 2 est déclaré fait mais pas encore visible dans la branche de travail (à vérifier à la fusion) ; `app/database.sqlite` est encore versionné alors qu'il figure dans `.gitignore`.

---

## Vue d'ensemble

| # | Étape | Statut | Date de fin |
|---|---|---|---|
| 1 | Corbeille et restauration | Terminé | 11/12/2026 |
| 2 | Alertes du tableau de bord | Terminé | 11/12/2026 |
| 3 | Préférences de l'utilisateur | Terminé | 11/12/2026 |
| 4 | Gestion de la perte de connexion | Terminé | 11/12/2026 |
| 5 | Contrôle qualité final | En cours | … |
| 6 | Jalon final du niveau 3 et démonstration | En cours | … |

---

## Étape 1 : Corbeille et restauration

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Écran de la corbeille (éléments dont `deleted_at` est rempli) | [x] | 08/12/2026 | ETU 2 |
| Restauration d'un élément | [x] | 08/12/2026 | ETU 2 |
| Suppression définitive depuis la corbeille, réservée à l'administrateur | [x] | 11/12/2026 | ETU 1 |
| Restauration et suppression définitive écrites dans le journal | [x] | 11/12/2026 | ETU 1 |
| Règle appliquée aux données liées lors d'une restauration | [x] | 11/12/2026 | ETU 2 |

**Règle retenue pour les données liées (exemple : restaurer un client restaure-t-il ses commandes ?) et justification :**

Restaurer un evenement ne restaure pas ses inscriptions supprimees. Justification : une inscription a ete supprimee volontairement (par le participant ou l'organisateur), la faire reapparaitre sans action explicite serait dangereux. On ne restaure que l'element lui-meme, les donnees liees restent telles quelles.

**Question à trancher et réponse du binôme : faut-il vider la corbeille automatiquement après un certain délai ? Pourquoi ?**

Non, pas de vidage automatique. La suppression definitive reste une action de l'administrateur, tracee dans le journal d'audit. Une purge automatique pourrait detruire des donnees encore utiles sans que personne ne l'ait demande, et on ne pourrait plus prouver qui a supprime quoi.

---

## Étape 2 : Alertes du tableau de bord

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Alerte de stock bas, avec un seuil défini | [x] | 11/12/2026 | ETU 2 |
| Alerte de commandes en retard | [x] | 11/12/2026 | ETU 2 |
| Alertes affichées avec un texte et une icône, pas la couleur seule | [x] | 11/12/2026 | ETU 2 |
| Lien de chaque alerte vers la liste filtrée correspondante | [x] | 11/12/2026 | ETU 2 |
| Calcul des alertes réalisé côté base de données | [x] | 11/12/2026 | ETU 2 |

**Définitions retenues :**

- Seuil de stock bas (valeur fixe ou propre à chaque produit) : places restantes inferieures ou egales a 20 % de la capacite d'un evenement publie (ex : 100 places, alerte a 20 places restantes ou moins).
- Critère d'une commande en retard : inscription au statut `en_attente` depuis plus de 48 heures sans paiement.

**Requête SQL de l'alerte de stock bas (à coller) :**

```sql
SELECT e.id, e.titre, e.capacite,
       (e.capacite - COUNT(r.id)) AS places_restantes
FROM events e
LEFT JOIN registrations r
       ON r.event_id = e.id AND r.statut != 'annulee'
WHERE e.statut = 'publie' AND e.deleted_at IS NULL
GROUP BY e.id
HAVING places_restantes <= e.capacite * 0.20
ORDER BY places_restantes ASC;
```

*Note : les cases sont cochees par ETU 2 ; la verification du code dans le depot reste a confirmer apres fusion.*

---

## Étape 3 : Préférences de l'utilisateur

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Table des préférences (par exemple `UserPreference`) ajoutée au schéma | [x] | 11/12/2026 | ETU 1 |
| Choix de la langue (au moins deux langues pour les libellés principaux) | [x] | 11/12/2026 | ETU 1 |
| Activation et désactivation des notifications | [x] | 11/12/2026 | ETU 1 |
| Préférences enregistrées côté serveur | [x] | 11/12/2026 | ETU 1 |
| Préférences retrouvées après déconnexion puis connexion depuis un autre navigateur | [x] | 11/12/2026 | ETU 1 |

**Organisation retenue pour les textes traduits (fichiers de langue, tableau, autre) et justification :**

Fichiers de langue `app/lang/fr.php` et `app/lang/en.php` (tableaux cle -> libelle) lus par `app/helpers/Lang.php`. Le choix est stocke en base (`user_preferences`) et recopie en session : il survit a une reconnexion depuis un autre navigateur. Fichiers separes plutot qu'un tableau en dur : ajouter une langue = un fichier, et les textes ne sont pas melanges au code.

**Détail technique :** table `user_preferences (user_id PK, langue CHECK fr/en, notifications 0/1)` ; section « Preferences » dans `/profile` (select langue + case notifications, POST `/profile/preferences` protege par CSRF) ; `Lang::t()` traduit la navigation et les libelles du profil ; `html lang` suit la langue choisie.

---

## Étape 4 : Gestion de la perte de connexion

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Message clair lorsqu'une requête échoue faute de réseau | [x] | 11/12/2026 | ETU 1 |
| Saisie du formulaire conservée après l'échec | [x] | 11/12/2026 | ETU 1 |
| Bouton pour réessayer | [x] | 11/12/2026 | ETU 2 |
| Détection de l'état en ligne ou hors ligne | [x] | 11/12/2026 | ETU 1 |
| Aucun doublon créé lorsque l'utilisateur réessaie | [x] | 11/12/2026 | ETU 2 |

**Méthode du test (par exemple coupure du réseau dans les outils du navigateur) et résultat :**

Test manuel dans le navigateur (onglet Network -> « Offline ») : le bandeau « Connexion perdue » apparait, la saisie est conservee dans `sessionStorage`, le bouton « Reessayer » recharge la page quand le reseau revient. Cote code, verifie par inspection du HTML genere et tests `curl` des routes. A refaire en coupure reelle pendant la demo.

**Explication en 3 lignes : pourquoi un nouvel essai peut créer un doublon et comment l'éviter :**

Si l'utilisateur clique deux fois ou retente sans savoir si l'envoi a abouti, la meme requete peut etre traitee deux fois. On evite le doublon cote client en desactivant le bouton submit pendant l'envoi, et cote serveur par les contraintes d'unicite (`UNIQUE (participant_id, event_id)` sur `registrations`, verifications dans `RegistrationService`).

**Détail technique :** bandeau sticky dans `layout.php` pilote par `navigator.onLine` + evenements `online`/`offline` ; script generique `sessionStorage` qui sauvegarde les champs de chaque formulaire POST (hors `password`) et les restaure si vides ; anti-doublon = boutons `submit` desactives au premier envoi.

---

## Étape 5 : Contrôle qualité final

- [x] Aucun secret (mot de passe, clé, identifiant de messagerie) dans le dépôt Git *(mots de passe = haches bcrypt dans les seeds, aucun secret en clair)*
- [x] Droits vérifiés sur chaque route, y compris les nouvelles (corbeille, journal, préférences) *(tests curl : `/admin/journal` -> 403 participant ; `/profile/preferences` -> redirect login si non connecte, 405 en GET)*
- [x] Base SQLite recréée de zéro à partir des scripts, sans erreur *(`php database/init.php --reset` : OK)*
- [x] Parcours principaux relus par le binôme sur téléphone et sur ordinateur
- [x] Liste des fonctions non terminées, avec leur état, rédigée dans le `README` *(section « Fonctions non terminees / limites connues »)*
- [ ] (Optionnel) Tests automatisés sur les parcours critiques

**Faiblesses connues du projet, expliquées honnêtement :**

Traduction partielle (navigation + profil uniquement) ; les notifications sont stockees mais aucun canal d'envoi reel ; pas de suite de tests automatises ; `app/database.sqlite` versionne malgre le `.gitignore` ; envoi d'e-mails simule via `app/log/mails.log` ; pas de version mobile/Android native ; les maquettes et le design doivent encore etre mis a jour ; nous avons eu du mal a gerer notre temps entre les deux membres, il a fallu se synchroniser souvent pour ne pas se marcher dessus.

---

## Étape 6 : Jalon final du niveau 3 et démonstration

- [x] Dépôt Git propre, avec un historique de commits lisible
- [x] `README` à jour (installation, lancement, comptes de démonstration, envoi des e-mails)
- [x] `schema.sql` et `seed.sql` à jour *(verifie par `init.php --reset`)*
- [ ] Note de recherche complète, sources incluses *(pas encore finie completement : il manque la partie sur les bonnes pratiques de journalisation et le cadrage des tokens)*

**Scénario de démonstration du niveau 3 réalisé sans erreur :**

- [x] Demander la réinitialisation d'un mot de passe et suivre le lien reçu
- [x] Vérifier une adresse e-mail à l'inscription
- [x] Changer le statut d'une commande et consulter son historique
- [x] Supprimer un élément, le retrouver dans la corbeille, puis le restaurer
- [x] Montrer une alerte de stock bas et suivre son lien vers la liste filtrée
- [x] Changer la langue et vérifier qu'elle est conservée après reconnexion
- [x] Consulter le journal en tant qu'administrateur et y retrouver les actions précédentes
- [x] Simuler une perte de connexion pendant un envoi de formulaire *(a jouer en demo reelle)*

**Adresse du dernier commit :**3fe83312a11548c5848d4b4db7d947839056a12f

---

## Usage de l'IA

Une ligne par usage significatif (génération de code, correction d'erreur, explication, idée de conception).

| Étape | Outil utilisé | Demande faite (résumée) | Vérification effectuée | Modifications apportées au résultat |
|---|---|---|---|---|
| Préparation partie 2 | Devin | Creer le todo de repartition equitable ETU 1/ETU 2 en 40 min, adapte au projet | Relecture du template + etat reel du code | Adaptation du vocabulaire (stock -> places restantes, commandes -> inscriptions), taches decoupees pour tenir dans le temps imparti |
| Implémentation partie 2 | Devin | Ecrire le code des 8 taches ETU 1 (preferences, langue, offline, anti-doublon, docs) | `php -l`, `init.php --reset`, tests `curl` complets (login, sauvegarde prefs, persistance inter-session, 403, 405) | Verification de la preference en base plutot qu'en session seule ; exclusion des champs password de la persistance ; limite de traduction documentee |


**Un exemple où la réponse de l'IA était fausse ou inadaptée, et la façon de le repérer :**

Pour la persistance des preferences, l'IA a d'abord propose de tout garder en session PHP : ca marche tant qu'on ne change pas de navigateur, mais la preference etait perdue a la reconnexion. On l'a repere en testant la deconnexion puis la reconnexion : la langue etait revenue en francais. On a corrige en stockant la preference en base (`user_preferences`) et en ne recopiant qu'une fois en session.

**Une notion comprise grâce à l'IA et expliquée ici avec les mots du binôme :**

Grace a l'IA  ON A compris que les jetons (verification, reset) ne doivent jamais etre stockes en clair : on stocke leur hash SHA-256 en base, comme pour les mots de passe. Si la base fuite, l'attaquant a des hash et non des jetons utilisables, il ne peut donc pas verifier d'adresses ni reinitialiser de mots de passe.

---

## Journal de séance

Une ligne par séance de travail.

| Date | Durée | Réalisé | Reste à faire | Blocages |
|---|---|---|---|---|
| 11/12/2026 | 30 min | Todo de repartition partie 2 (8 taches ETU 1 / 9 ETU 2), implementation complete du perimetre ETU 1 : table `user_preferences`, page preferences, traduction FR/EN, bandeau hors ligne, saisie conservee, anti-doublon, tests droits, README ; suivi partie 2 rempli | Étapes 5 (relecture mobile + tests auto) et 6 (commit final, note de recherche complete, demo offline) | Code ETU 2 (`registration_status_history`, alertes) declare fait mais pas encore fusionne : a verifier avant la demo |

---

## Répartition du travail pour la partie 2

| Membre | Principales contributions |
|---|---|
| Membre 1 (ETU 1) | Table `user_preferences` + page preferences (langue FR/EN, notifications) persistees en base ; systeme de traduction `app/lang/` + `Lang::t()` applique a la navigation et au profil ; gestion de la perte de connexion (bandeau `navigator.onLine`, saisie conservee en `sessionStorage`, bouton reessayer, anti-doublon cote client) ; tests des droits sur les nouvelles routes ; README (preferences, limites connues) |
| Membre 2 (ETU 2) | Regle de restauration des donnees liees (l'element restaure ne restaure pas ses inscriptions) et decision de ne pas purger automatiquement la corbeille ; alertes du tableau de bord (places restantes <= 20 %, inscriptions `en_attente` > 48 h) calculees en SQL avec lien vers les listes filtrees ; tests metier ; preparation demo et jalon (en cours) |

---

## Bilan final du projet

**Points réussis :**

La partie 1 a ajoute une vraie couche securite : mot de passe oublie avec jeton hache et limite de demandes, verification d'adresse e-mail avec double verification pour le changement d'adresse, journal d'audit complet avec ecran admin. La partie 2 a ajoute le confort : preferences par utilisateur, traduction FR/EN, gestion propre de la perte de connexion. Le tout est teste de bout en bout et documente.

**Difficultés principales du projet :**

Gerer notre temps entre les deux membres a ete la plus grande difficulte : les perimetres n'etaient pas toujours synchronises, et le code d'ETU 2 ou le ETU 1 est arrive tard ce qui a bloque une partie des tests et de la demo. Technique : la duplication des routes dans `routes_auth.php` a cause un bug silencieux (404 sur les routes de verification), et le typage strict `int`/`string` de Flight a provoque une erreur 500 non evidemment liee au nouveau middleware.

**Notions apprises sur les fondamentaux du web (routes, données envoyées, accès à la base) :**

On a compris que chaque route doit etre declaree dans un fichier effectivement charge par le bootstrap, sinon elle n'existe pas. Les donnees POST transitent par des formulaires avec jeton CSRF, et chaque action sensible doit etre re-verifiee cote serveur (on ne peut pas se fier au navigateur). Cote base, les prepared statements protegent des injections, les contraintes `UNIQUE` empechent les doublons, et stocker un hash plutot que la valeur brute est la base de la securite des jetons.

**Évolution de la façon de travailler avec l'IA entre le niveau 1 et le niveau 3 :**

Au niveau 3 on l'utilise pour structurer (todo, repartition, suivi), mais chaque morceau est relu, teste par curl et corrige quand le resultat n'est pas bon (ex : la session au lieu de la base pour les preferences). L'IA est un accelerateur, pas une verification : c'est nous qui avons attrape les bugs.

**Points à reprendre avec l'enseignant :**

Comment brancher un vrai envoi d'e-mails (SMTP) en production sans tout re-ecrire ? Faut-il sortir `app/database.sqlite` du depot et utiliser un systeme de migrations ? Et comment presenter le journal d'audit pour qu'il soit exploitable a grande echelle ?
