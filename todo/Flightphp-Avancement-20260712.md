# Suivi d'avancement du binôme

    Fichier à remplir au fil du projet et à rendre au format Markdown.
    Garder la structure telle quelle : remplacer uniquement les champs `…` et cocher les cases `[x]`.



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

*Légende des statuts :* À faire · En cours · Terminé · Bloqué

---

## Vue d'ensemble

| # | Étape | Statut | Date de fin |
|---|---|---|---|
| 1 | Organisation du binôme | Termine | 08/12/2026 |
| 2 | Environnement installé | Termine | 07/12/2026 |
| 3 | Premier « Hello » avec Flight | Termine | 07/12/2026 |
| 4 | Cahier des charges lu et note de recherche commencée | Termine | 08/12/2026 |
| 5 | Modèle de données et base SQLite | Termine | 08/12/2026 |
| 6 | Première entité de bout en bout (clients) | Termine | 08/12/2026 |
| 7 | Authentification et rôles | Termine | 08/12/2026 |
| 8 | Maquettes et retours visuels | En cours | 08/12/2026 |
| 9 | Jalon de fin de séance | En cours | 08/12/2026 |

---

## Étape 1 : Organisation du binôme

- [x] Contexte et nom du projet choisis
- [x] Dépôt Git partagé créé, les deux membres y ont accès
- [x] .gitignore en place (au minimum vendor/)
- [x] Règles de travail écrites (branches, messages de commit)

*Répartition du travail pour cette étape :* ETU 2 (mahery069) a cree le depot, ajoute le TODO partage et initialise Flight. ETU 1 (Sedra276) a prepare les tests et pris en charge les fichiers lies aux comptes. Le travail se fait sur une branche par fonctionnalite, fusionnee dans dev par pull request.

*Difficultés rencontrées :* repartir le travail de facon equitable (73 points de charge chacun, estimes par tache) tout en evitant qu'une tache depende de celle de l'autre. Solution : chacun travaille dans ses propres fichiers (schemas SQL, routes, vues separes) et nous avons fixe ensemble un contrat commun (noms des tables, cles de session, noms des fonctions fournies par chacun). Au debut, le clonage du depot de l'ecole en HTTPS a echoue a cause du certificat du serveur ; le passage par SSH a regle le probleme.

---

## Étape 2 : Environnement

- [x] PHP installé 
- [x] Composer installé 
- [x] Extension pdo_sqlite présente 
- [x] Environnement identique ou comparable chez les deux membres

*Difficultés rencontrées et solutions trouvées :* le dossier vendor/ du projet de depart etait incomplet (erreur « Failed opening required … tracy/src/Tracy/functions.php »). Solution : supprimer vendor/ puis relancer composer install.

---

## Étape 3 : Premier « Hello » avec Flight

- [x] FlightPHP installé
- [x] Une première route répond dans le navigateur
- [x] Choix de départ : ~minimal~ / squelette (barrer la mention inutile)
- [x] Le rôle de chaque dossier ou fichier principal est compris

*Explication, en 3 lignes, du chemin parcouru par une requête (navigateur, route, réponse) :*

Le navigateur envoie une requete (par exemple GET /login) au serveur PHP, qui execute public/index.php. Ce fichier charge l'autoload Composer, la configuration, les services et les routes, puis Flight compare l'adresse et la methode HTTP aux routes declarees. La route appelee execute son controleur, qui prepare les donnees et rend une vue : le HTML produit est renvoye au navigateur comme reponse.

---

## Étape 4 : Cahier des charges et note de recherche

- [x] Cahier des charges lu par les deux membres
- [x] Rôles et droits de chaque rôle définis (tableau ci-dessous)
- [x] Réponses aux pistes de recherche commencées

*Droits par rôle :* (Utilisateur = Participant ; Gestionnaire = Organisateur et Responsable)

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

*Pistes de recherche traitées :*

| Piste | Réponse en 3 à 5 lignes | Source consultée |
|---|---|---|
| Comment stocker un mot de passe en securite ? | On ne stocke jamais le mot de passe en clair : on stocke son empreinte, calculee avec un algorithme lent et sale. En PHP, password_hash produit cette empreinte (salage automatique) et password_verify la compare a la saisie. Ainsi, une fuite de la base ne revele pas les mots de passe. | Manuel PHP : password_hash ; OWASP Cheat Sheet Series : Password Storage |
| Comment se proteger du CSRF dans un formulaire ? | Une page tierce peut faire envoyer un formulaire a un utilisateur connecte, a son insu. On genere un jeton aleatoire stocke en session, place dans chaque formulaire POST et verifie cote serveur avant tout traitement. Une requete sans le bon jeton est refusee. | OWASP Cheat Sheet Series : Cross-Site Request Forgery Prevention |
| Pagination cote client ou cote serveur ? | Cote serveur : la requete ne renvoie que la page demandee grace a LIMIT et OFFSET, au lieu de charger toutes les lignes. Le tri se limite a une liste blanche de colonnes pour eviter l'injection SQL par ORDER BY. | Documentation SQLite : SELECT, clause LIMIT |

---

## Étape 5 : Modèle de données et base SQLite

- [x] Attributs, types, clés et contraintes définis pour chaque entité
- [x] Schéma du modèle dessiné (image ou fichier ajouté au dépôt)
- [x] Fichier schema.sql écrit
- [x] Fichier seed.sql avec des données de démonstration
- [x] Base SQLite créée à partir des scripts
- [x] Connexion PDO fonctionnelle

*Entités retenues et choix importants (clés, contraintes, suppression logique ou non) :*

Les entites sont users, participants, audit_logs, categories, events, registrations, registration_lines et payments, reparties en deux scripts (schema_auth.sql et schema_events.sql) pour que chaque membre travaille dans ses fichiers. Chaque table a une cle primaire auto-incrementee ; les cles etrangeres sont en ON DELETE RESTRICT (sauf les lignes d'inscription, supprimees avec leur inscription). Contraintes : e-mail UNIQUE, role et statuts en CHECK, capacite positive, prix positif ou nul, et UNIQUE (participant, evenement) pour empecher la double inscription. Suppression logique par la colonne deleted_at (evenements et participants) ; une inscription annulee passe au statut annulee. Les scripts sont executes dans l'ordre schema_auth, schema_events, seed_auth, seed_events par database/init.php, car les evenements dependent des comptes.

*Difficultés rencontrées :* dans SQLite, les cles etrangeres ne sont pas verifiees par defaut : il faut activer PRAGMA foreign_keys = ON a chaque connexion. L'ordre d'execution des scripts compte aussi, car les tables des evenements font reference a celles des comptes. Enfin, la contrainte UNIQUE (participant, evenement) empeche de se reinscrire apres une annulation : ce choix n'est pas encore tranche (voir points a reprendre avec l'enseignant).

---

## Étape 6 : Première entité de bout en bout (clients)

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Liste | [x] | 08/12/2026 | ETU 2 |
| Pagination | [x] | 08/12/2026 | ETU 2 |
| Détail | [x] | 08/12/2026 | ETU 2 |
| Page 404 pour un identifiant inexistant | [x] | 08/12/2026 | ETU 2 |
| Formulaire de création avec validation côté serveur | [x] | 08/12/2026 | ETU 2 |
| Modification | [x] | 08/12/2026 | ETU 2 |
| Suppression avec confirmation | [x] | 08/12/2026 | ETU 2 |

*Choix techniques justifiés (organisation du code, gestion des erreurs, validation) :*

La premiere entite traitee de bout en bout est l'evenement, entite centrale d'EventManager (les participants jouent le role des clients du cahier). Le code est separe en trois couches : un depot (EventRepository) pour l'acces a la base, un controleur (EventController) qui lit et valide l'adresse, et une vue (views/events/list.php) qui affiche. La requete est preparee (protection contre l'injection SQL), la pagination se fait cote serveur avec LIMIT et OFFSET, et le tri est limite a une liste blanche de colonnes. Recherche, filtres (categorie, statut, periode) et page courante sont conserves dans l'adresse, et la vue prevoit l'etat « liste vide ». La fiche detail charge l'evenement avec sa categorie, son organisateur et le nombre d'inscrits en une seule requete avec jointures (pour eviter le probleme N+1) ; un identifiant inexistant renvoie une page 404. La validation se fait cote serveur (EventValidator : titre requis, date future, capacite positive, prix positif ou nul, categorie existante) ; en cas d'erreur la saisie est conservee, et apres un envoi reussi on redirige vers une autre page (motif POST-redirect-GET) pour eviter le double envoi. La suppression demande une confirmation, passe par une requete POST avec jeton CSRF et reste logique (evenement annule ou marque supprime, bloquee s'il a des inscriptions), avec une corbeille pour restaurer. Les inscriptions suivent la meme organisation : un depot (RegistrationRepository) avec liste paginee et filtre sur le statut, ou un participant ne voit que les siennes, un controleur (RegistrationController) pour l'inscription et l'annulation avec jeton CSRF, et un ecran de choix du type de billet et de la quantite avec le total calcule et un message d'erreur quand l'evenement est complet. Les paiements ont leur propre controleur (PaymentController) : saisie d'un paiement, historique et solde restant d'une inscription.

---

## Étape 7 : Authentification et rôles

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Inscription | [x] | 08/12/2026 | ETU 1 |
| Connexion avec mot de passe haché | [x] | 08/12/2026 | ETU 1 |
| Déconnexion | [x] | 08/12/2026 | ETU 1 |
| Protection des pages selon le rôle | [x] | 08/12/2026 | ETU 1 |
| Contrôle des droits sur chaque route | [x] | 08/12/2026 | les deux |

*Test de sécurité réalisé (exemple : changer l'identifiant dans l'adresse) et résultat :*

Tests realises sans session, avec le serveur PHP local : /events/create, /events/1/edit et /dashboard renvoient tous une redirection 302 vers /login. L'acces anonyme est donc bloque par AuthMiddleware, et les routes sont bien protegees par AuthMiddleware et RoleMiddleware. Le refus 403 pour un utilisateur connecte avec un mauvais role (par exemple un participant sur /events/create) et le changement d'identifiant dans l'adresse sont assures par RoleMiddleware et PolicyService ; leur verification avec un compte participant reste a confirmer.

---

## Étape 8 : Maquettes et retours visuels

- [ ] Croquis ou maquettes des écrans principaux ajoutés au dépôt
- [x] Messages de succès et d'erreur présents
- [x] État « liste vide » présent
- [x] Indicateur de chargement ou retour après une action

*Décisions de design prises (couleurs, polices, composants) :* les maquettes ont ete pensees le 07/12 au soir, en s'inspirant du site de billetterie billetclic.com (consulte le 08/12/2026). Couleurs : un rose vif (magenta) pour les titres, les prix et les boutons d'action principaux, un fond sombre pour l'en-tete, du blanc pour les cartes et le fond des pages, et un bleu reserve au bouton de connexion pour le distinguer des actions de reservation. Police : une police sans empattement, en gras pour les titres et en poids normal pour le texte, avec une taille de titre nettement plus grande que le texte pour marquer la hierarchie. Composants : un en-tete commun (logo, barre de recherche, boutons « S'inscrire » et « Se connecter ») ; des cartes d'evenement avec l'affiche, le titre, le lieu, l'heure, la fourchette de prix, un badge de date (jour et mois) et un bouton pleine largeur « Je reserve ma place » ; un panneau lateral « Explorer les evenements » qui liste les categories avec leur nombre d'evenements ; un panneau « Trier par date » (aujourd'hui, demain, cette semaine, ce mois-ci) qui correspond a notre filtre de periode ; un menu qui change selon le role. Points a verifier avant de rendre : le contraste entre le texte blanc et le rose des boutons (rapport minimal de 4,5 pour 1 pour du texte normal, d'apres les regles d'accessibilite WCAG 2.1, critere 1.4.3) et une taille minimale des zones cliquables (au moins 24 par 24 pixels d'apres WCAG 2.2, critere 2.5.8, idealement 44 par 44).
---

## Étape 9 : Jalon de fin de séance

- [ ] Dépôt Git propre, avec un historique de commits lisible
- [ ] README expliquant comment installer et lancer le projet
- [x] Base SQLite créée par script
- [x] Liste des clients affichée depuis la base

---

## Journal de séance

Une ligne par séance de travail.

| Date | Durée | Réalisé | Reste à faire | Blocages |
|---|---|---|---|---|
| 07/12/2026 | 2h | Depot, TODO partage, initialisation de Flight, scripts SQL des comptes et des evenements, jeux de demonstration | Service d'authentification | Dossier vendor/ incomplet, resolu par une reinstallation |
| 07/12/2026 (soir) | 3h | Service d'authentification, limitation des tentatives, pages de connexion et d'inscription, reinitialisation du mot de passe, gabarit commun, liste paginee des evenements ; reflexion sur les maquettes des ecrans | Protection par role, detail, formulaires, suppression | … |
| 08/12/2026 (matin) | 1h | Correction du jeton CSRF | Fusion de la liste des evenements dans dev | … |
| 08/12/2026 | 4h | Middlewares de connexion et de role, regles de propriete des donnees, routes des comptes et des evenements, page 404, menu selon le role, page d'accueil, detail d'un evenement, formulaire et validation, inscription a un evenement, paiements, suppression logique avec confirmation, corbeille | Profil, messages de retour, administration, tableau de bord, gestion des participants, maquettes, README | … |
| 08/12/2026 (suite) | 3h | Tableau de bord (indicateurs, donnees du graphique, vue), profil et changement de mot de passe, administration des comptes et des categories | Messages de retour (Flash) et etats d'ecran, middlewares a verifier dans dev, test de securite, maquettes, README | Fichiers AuthMiddleware.php et RoleMiddleware.php absents de la branche tableau-de-bord |
| 08/12/2026 (fin) | 2h | Liste des inscriptions, inscription et annulation, ecran d'inscription, ecran des paiements ; fusion de tableau-de-bord dans dev ; test de securite sans session (redirection 302 vers /login sur les trois routes protegees) | Messages de retour (Flash) et etats d'ecran, test du refus 403 avec un compte participant, gestion des participants, journal des actions, notifications, maquettes, README | La page /login a affiche un 404 pendant le test (vue absente de la branche testee) : a verifier apres la fusion dans dev |
| 08/12/2026 (maintenant) | 1h | Messages de retour (Flash) et etats d'ecran (loading, empty, error) ; mise a jour du suivi d'avancement | Maquettes dans le depot, README, test du refus 403 avec un compte participant, jalon de fin de seance | … |

---

## Répartition globale du travail

| Membre | Principales contributions |
|---|---|
| Membre 1 | Schema et jeu de demonstration des comptes, AuthService (inscription, connexion, deconnexion, limitation des tentatives, mot de passe oublie), jeton CSRF, pages de connexion, d'inscription et gabarit commun, middlewares de connexion et de role, regles de propriete des donnees, routes des comptes, menu selon le role, page d'accueil, gestion globale des erreurs, profil et changement de mot de passe, administration des comptes et des categories |
| Membre 2 | Depot et initialisation de Flight, schema et jeu de demonstration des evenements, script init.php, liste paginee des evenements (depot, controleur, vue), pagination reutilisable, routes des evenements, page 404, detail d'un evenement, formulaire et validation, inscription a un evenement avec controle des places, paiements, suppression logique avec confirmation, corbeille, tableau de bord (indicateurs, donnees du graphique, vue), liste des inscriptions, inscription et annulation, ecran d'inscription, ecran des paiements, messages de retour (Flash), etats d'ecran, test de securite sans session |

---

## Bilan du binôme

*Points réussis :* l'authentification est complete : inscription, connexion avec mot de passe hache, deconnexion, limitation des tentatives, jeton CSRF, mot de passe oublie et protection des routes par role. La base SQLite se recree entierement par script (database/init.php --reset) avec des comptes de demonstration pour chaque role. La liste des evenements est paginee cote serveur, avec tri, recherche et filtres, et le code est organise en couches (depot, controleur, vue). Le travail a ete reparti de facon equitable (73 points chacun) dans des fichiers separes, avec une branche par fonctionnalite et des pull requests vers dev, ce qui a limite les conflits. Nous estimons notre niveau a environ 14/20 : le coeur de l'application fonctionne, mais le projet n'est pas encore termine.

*Difficultés principales du projet :* le dossier vendor/ du projet de depart etait incomplet et empechait tout demarrage. Le fichier de configuration n'etant pas versionne, chaque membre doit le recreer a partir de l'exemple. Une erreur dans le jeton CSRF a demande une correction apres la premiere version. Pendant le test de securite, les fichiers de middlewares etaient absents de la branche testee et la page /login affichait un 404 : nous avons compris l'importance de fusionner souvent dans dev et de tester apres chaque fusion. Il a aussi fallu gerer les dependances entre nos travaux (les evenements dependent des comptes) en fixant un contrat commun et un ordre d'execution des scripts SQL. Ce qui reste faible : les maquettes ne sont pas encore au depot, le README manque et le test du refus 403 avec un compte participant reste a confirmer.

*Notions apprises sur les fondamentaux du web (routes, données envoyées, accès à la base) :* une route associe une adresse et une methode HTTP (GET pour lire, POST pour envoyer) a une fonction, et Flight execute celle qui correspond a la requete. Les donnees d'un formulaire arrivent par POST et doivent toujours etre validees cote serveur, jamais seulement dans le navigateur. L'acces a la base passe par des requetes preparees pour eviter l'injection SQL, et les cles etrangeres doivent etre activees dans SQLite.La session, identifiee par un cookie, permet de garder l'utilisateur connecte, et les middlewares verifient la connexion et le role avant d'executer la route. Le hachage des mots de passe et le jeton CSRF protegent les comptes et les formulaires.

*Points à reprendre avec l'enseignant :* la premiere entite de bout en bout est « evenements » au lieu de « clients » : a faire valider. Autres points : accepter cinq roles (visiteur, participant, organisateur, responsable, administrateur) au lieu de quatre, et decider si un participant peut se reinscrire a un evenement apres une annulation.
