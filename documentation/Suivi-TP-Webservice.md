# Suivi — TP Webservices REST avec versions

**Binôme** : ETU004141(Sedra276)-ETU004546(mahery069)
**Classe / promotion** : P18-A
**Dépôt Git** : https://github.com/mahery069/EVENT-GESTION.git

> Remplissez ce fichier au fil du TP, après chaque partie. Il sera récupéré en fin de séance.
> Statuts possibles : `À faire` · `En cours` · `Fait` · `Bloqué`

---

## 1. Avancement

| Partie | Intitulé | Statut | Temps passé (min) | Commit (hash court) |
|--------|----------|--------|-------------------|---------------------|
| 0 | Préparation (socle commun) | Fait | 15 | 5951ce0 |
| 1 | Isoler le modèle | Fait | 20 (chacun) | Sedra : 6e63e35 · Mahery : d156e9d |
| 2 | Première route API v1 | Fait | 15 (chacun) | Sedra : 03d844c · Mahery : 4502197 |
| 3 | Codes HTTP et erreurs JSON | Fait | 15 (chacun) | Sedra : 4345aa0 · Mahery : 5f41890 |
| 4 | POST, PUT, DELETE | Fait | 30 (chacun) | Sedra : 03d844c · Mahery : e40fd5e |
| 5 | Validation et format d'erreur v1 | Fait | 15 (chacun) | Sedra : 03d844c · Mahery : 0296c7b |
| 6 | Pourquoi versionner (exercice) | Fait | 10 (chacun) | Sedra : 03d844c · Mahery : À faire |
| 7 | Version 2 | Fait | 45 (chacun) | Sedra : 03d844c · Mahery : À faire |
| 8 | Dépréciation de la v1 | À faire | | |
| 9 | Documentation | À faire | | |
| 10 | Facultatif | À faire | | |

---

## 2. Preuves de fonctionnement

Collez, pour chaque partie terminée, la commande curl utilisée et les premières lignes de la réponse (code de statut compris).

### Partie 2 — GET /api/v1/participants (Sedra)

$ curl -i http://localhost:8000/api/v1/participants
HTTP/1.1 200 OK
Content-Type: application/json
[ { "id": 1, "user_id": 1, "nom": "Rakoto Jean", "email": "...", "telephone": "034 00 000 01", "date_creation": "2026-12-15 06:56:02" }, ... ]

$ curl -i http://localhost:8000/api/v1/participants/1
HTTP/1.1 200 OK
Content-Type: application/json
{ "id": 1, "user_id": 1, "nom": "Rakoto Jean", ... }

**Mahery — GET /api/v1/events :**
$ curl -i http://localhost:8000/api/v1/events
HTTP/1.1 200 OK
Content-Type: application/json
[ { "id": 5, "titre": "Test Transitions", "date_debut": "...", "statut": "publie", "category_id": 1, "organizer_id": 3 }, ... ]

$ curl -i http://localhost:8000/api/v1/events/1
HTTP/1.1 200 OK
{ "id": 1, "titre": "Conférence sur le numérique", "date_debut": "...", "lieu": "Antananarivo", "capacite": 100, "prix": 20000, "statut": "publie", "category_id": 1, "organizer_id": 3 }
*Format plat v1 : tableau direct sans enveloppe data/meta, sans category_nom ni organizer_email.*

### Partie 3 — 404 JSON (Sedra — participants)

$ curl -i http://localhost:8000/api/v1/participants/99999
HTTP/1.1 404 Not Found
Content-Type: application/json
{ "erreur": "Participant introuvable" }

$ curl -s http://localhost:8000/api/v1/participants/4   (soft-delete, deleted_at rempli)
HTTP/1.1 404 Not Found
{ "erreur": "Participant introuvable" }

$ curl -s http://localhost:8000/api/v1/inconnu
HTTP/1.1 404 Not Found
{ "erreur": "Route API introuvable" }        (JSON via le notFound du socle)

*Mahery :evenements*
$ curl -i http://localhost:8000/api/v1/events/99999
HTTP/1.1 404 Not Found
{ "error": "Événement non trouvé" }

$ curl -i http://localhost:8000/api/v1/inconnu
HTTP/1.1 404 Not Found
{ "error": "Route non trouvée" }

$ curl -i http://localhost:8000/api/v1/events/5   (deleted_at rempli via sqlite)
HTTP/1.1 404 Not Found
{ "error": "Événement non trouvé" }

### Partie 4 — POST / PUT / DELETE

**Sedra — participants :**
```bash
$ curl -i -X POST /api/v1/participants -d '{"nom":"Partie4","email":"p4@test.mg","telephone":"0340001111"}'
HTTP/1.1 201 Created
Location: /api/v1/participants/6

$ curl -i -X POST /api/v1/participants -d '{"nom":"Doublon","email":"nyavosedraniaina@gmail.com"}'
HTTP/1.1 409 Conflict
{ "erreur": "email : Cette adresse e-mail est déjà utilisée." }

$ curl -i -X POST /api/v1/participants -d '{"nom":"","email":"invalide"}'
HTTP/1.1 400 Bad Request
{ "erreur": "nom : Le nom est obligatoire et ne doit pas dépasser 100 caractères." }

$ curl -i -X PUT /api/v1/participants/6 -d '{"nom":"Modifie","email":"p4@test.mg"}'
HTTP/1.1 200 OK   (id inexistant -> 404, donnees invalides -> 400)

$ curl -i -X DELETE /api/v1/participants/6
HTTP/1.1 204    (puis GET -> 404)

$ curl -i -X DELETE /api/v1/participants/1   (inscriptions actives)
HTTP/1.1 409 Conflict
{ "erreur": "Suppression refusée : ce participant a des inscriptions non annulées." }

$ curl -i -X DELETE /api/v1/participants/99999
HTTP/1.1 404 Not Found
```
*Choix documenté : email déjà pris -> 409 CONFLICT (conflit de ressource, pas une erreur de saisie). mot_de_passe jamais exposé (table users non concernée).*

**Mahery — events :**
```bash
$ curl -i -X POST http://localhost:8000/api/v1/events -H "Content-Type: application/json" \
  -d '{"titre":"Test API","date_debut":"2027-04-01 10:00","lieu":"Test lieu","capacite":50,"prix":1000,"statut":"brouillon","category_id":1}'
HTTP/1.1 201 Created
Location: /api/v1/events/6
{ "id": 6, "titre": "Test API", "date_debut": "...", "lieu": "Test lieu", "capacite": 50, "prix": 1000, "statut": "brouillon", "category_id": 1, "organizer_id": 3 }

$ curl -i -X PUT http://localhost:8000/api/v1/events/6 -H "Content-Type: application/json" \
  -d '{"titre":"Test API modifié","date_debut":"2027-04-01 10:00","lieu":"Test lieu modifié","capacite":50,"prix":1000,"statut":"publie","category_id":1}'
HTTP/1.1 200 OK
{ "id": 6, "titre": "Test API modifié", ... }

$ curl -i -X DELETE http://localhost:8000/api/v1/events/6
HTTP/1.1 204 No Content
(pas de corps)
```

### Partie 5 — Validation (400)

**Sedra — participants :**
```bash
$ curl -i -X POST /api/v1/participants -d '{"nom":"","email":"invalide"}'
HTTP/1.1 400 Bad Request
{ "erreur": "nom : Le nom est obligatoire et ne doit pas dépasser 100 caractères." }
```

**Mahery — events :**
```bash
$ curl -i -X POST http://localhost:8000/api/v1/events -H "Content-Type: application/json" \
  -d '{"titre":"","date_debut":"2027-04-01 10:00","capacite":50,"prix":1000,"category_id":1}'
HTTP/1.1 400 Bad Request
{ "erreur": "titre : Le titre est requis" }
```
*Validation partagée via Event::valider, format v1 : { "erreur": "champ : message" }*

### Partie 7 — Liste v2 avec pagination et filtre

(commande + réponse)

### Partie 8 — En-têtes de dépréciation sur la v1

(commande + en-têtes reçus)

---

## 3. Exercice de la partie 6 : classement des changements

| # | Changement | Compatible ou cassant | Justification (1 phrase) |
|---|------------|-----------------------|--------------------------|
| 1 | Ajouter le champ email | Compatible | Ajouter un champ ne casse pas les clients existants qui l'ignorent |
| 2 | Renommer date_cmd en date_commande | Cassant | Les clients utilisant l'ancien nom ne trouveront plus la donnée |
| 3 | Passer montant à un objet {valeur, devise} | Cassant | Le type change de nombre à objet, ce qui casse le parsing |
| 4 | Ajouter le paramètre facultatif ?statut= | Compatible | Les clients sans ce paramètre continuent de fonctionner |
| 5 | Entourer la liste d'un objet { "data": [...] } | Cassant | La structure change de tableau à objet, casse le parsing |
| 6 | Renvoyer 404 au lieu d'une liste vide | Cassant | Le code de statut change, les clients s'attendant à 200 vont échouer |

---

## 4. Questions de réflexion

*Partie 2 — Que renvoie l'API quand la table est vide ? Est-ce du JSON valide ?*

Pour la v1 (format plat) : `[]` - tableau vide, c'est du JSON valide.

*Partie 7 — Pourquoi n'est-il pas nécessaire de dupliquer le SQL entre la v1 et la v2 ?*

Parce que les contrôleurs v1 et v2 peuvent utiliser le même modèle (Event/Participant) qui contient la logique SQL. Seule la présentation (format JSON via presenter) change.

*Partie 7 — Où modifier le code si une nouvelle règle de validation apparaît ? Combien de fichiers sont concernés ?*

Il faut modifier le validateur (EventValidator/ParticipantValidator) et éventuellement le modèle si la règle touche la base de données. Les contrôleurs v1 et v2 utilisent le même validateur, donc un seul fichier suffit.

*Partie 7 — Quel changement du cahier aurait pu être ajouté à la v1 sans la casser ? Pourquoi ne l'a-t-on pas fait ?*

L'ajout de filtres supplémentaires (ex: ?organizer_id=) aurait pu être compatible car c'est un paramètre facultatif. On ne l'a pas fait pour garder la v1 simple et minimale.

---

## 5. Test de non-régression de la v1

| Appel testé | Réponse identique avant/après la v2 ? (oui/non) | Si non, correction apportée |
|-------------|-----------------------------------------------|-----------------------------|
| Liste | | |
| Un élément | | |
| Élément inexistant (404) | | |
| Création | | |
| Validation (400) | | |
| Suppression | | |

---

## 6. Difficultés rencontrées

| Partie | Difficulté | Solution trouvée (ou question restée ouverte) |
|--------|------------|-----------------------------------------------|
| Partie 2 (Mahery) | Route API retournait 404 au lieu de JSON | Le fichier routes utilisait $app au lieu de $router, corrigé pour utiliser $router->group() |
| Partie 3 (Mahery) | Les erreurs 404 API renvoyaient du HTML | Ajouté un handler notFound dans bootstrap.php qui détecte /api/ et renvoie du JSON |
| Partie 2 (Mahery) | Format v1 avec enveloppe data/meta ne suivait pas le socle | Créé presenter dédié EventPresenterV1 pour format plat, déplacé contrôleur dans app/api/v1/controllers/ |

---

## 7. Usage de l'IA

L'IA est autorisée. Notez chaque usage significatif.

| Partie | Outil utilisé | Demande formulée (résumé) | Réponse utilisée telle quelle, adaptée ou rejetée ? | Vérification faite (test, lecture, curl) |
|--------|---------------|---------------------------|------------------------------------------------------|-------------------------------------------|
| Partie 2 (Mahery) | Cascade (Claude) | Créer EventControllerV1 avec méthodes index et show pour API JSON | Adaptée : modifié pour utiliser le modèle Event existant au lieu de dupliquer le SQL | Testé avec curl sur /api/v1/events et /api/v1/events/1 |
| Partie 3 (Mahery) | Cascade (Claude) | Ajouter handler 404 JSON pour les routes API | Adaptée : ajouté détection de /api/ dans l'URI pour différencier API et web | Testé avec curl sur /api/v1/inconnu |
| Partie 4 (Mahery) | Cascade (Claude) | Ajouter POST, PUT, DELETE dans EventControllerV1 | Adaptée : ajouté validation JSON et organizer_id fixe | Testé avec curl sur POST, PUT, DELETE |
| Partie 2 (Mahery) | Cascade (Claude) | Corriger format v1 pour suivre le socle (format plat) | Adaptée : créé presenter dédié et déplacé contrôleur dans app/api/v1/controllers/ | Testé avec curl pour vérifier format plat |

Question : citez une proposition de l'IA que vous avez dû corriger, et expliquez l'erreur.

L'IA a suggéré d'utiliser `$app->group()` dans le fichier de routes API, mais cela ne fonctionnait pas car la variable `$app` n'était pas disponible. J'ai corrigé en utilisant `$router->group()` qui est la variable passée par bootstrap.php.

---

## 8. Répartition du travail dans le binôme

| Membre | Parties principalement réalisées | Parties relues ou testées pour l'autre |
|--------|----------------------------------|----------------------------------------|
| Mahery (4546) | API events (v1) : GET, POST, PUT, DELETE, erreurs 404, handlers JSON, format plat, presenter v1 | Testé les routes participants de Sedra |
| Sedra (4141) | API participants (v1) : GET, POST, PUT, DELETE, erreurs 404, validation 409 | Testé les routes events de Mahery |

---

## 9. Bilan

*Trois notions retenues :*

1. Le versionnement d'API permet d'évoluer sans casser les clients existants
2. Les handlers d'erreur globaux (error, notFound) peuvent détecter le contexte (API vs web) pour adapter le format de réponse
3. La séparation entre modèle (logique métier/SQL), contrôleur et presenter permet de réutiliser le même code entre différentes versions d'API

*Une chose à améliorer dans votre API si vous aviez deux heures de plus :*

Ajouter l'authentification par token (JWT ou API key) pour sécuriser les endpoints POST/PUT/DELETE et limiter l'accès aux données sensibles.
