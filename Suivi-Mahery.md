# Suivi API v1 - Mahery

## 1. Avancement

| Partie | Intitulé | Statut | Temps passé (min) | Commit (hash court) |
|--------|----------|--------|-------------------|---------------------|
| 0 | Préparation (socle commun) | Fait | 15 | 5951ce0 |
| 1 | Isoler le modèle | Fait | 20 | d156e9d |
| 2 | Première route API v1 | Fait | 15 | 4502197 |
| 3 | Codes HTTP et erreurs JSON | Fait | 15 | 5f41890 |
| 4 | POST, PUT, DELETE | Fait | 30 | e40fd5e |
| 5 | Validation et format d'erreur v1 | Fait | 15 | 0296c7b |
| 6 | Pourquoi versionner (exercice) | Fait | 10 | À faire |
| 7 | Version 2 | Fait | 45 | À faire |
| 8 | Dépréciation de la v1 | À faire | | |
| 9 | Documentation | À faire | | |
| 10 | Facultatif | À faire | | |

---

## 2. Preuves de fonctionnement

Collez, pour chaque partie terminée, la commande curl utilisée et les premières lignes de la réponse (code de statut compris).

### Partie 2 — GET /api/v1/events (Mahery)

```bash
$ curl -i http://localhost:8000/api/v1/events
HTTP/1.1 200 OK
Content-Type: application/json
[ { "id": 5, "titre": "Test Transitions", "date_debut": "...", "statut": "publie", "category_id": 1, "organizer_id": 3 }, ... ]

$ curl -i http://localhost:8000/api/v1/events/1
HTTP/1.1 200 OK
{ "id": 1, "titre": "Conférence sur le numérique", "date_debut": "...", "lieu": "Antananarivo", "capacite": 100, "prix": 20000, "statut": "publie", "category_id": 1, "organizer_id": 3 }
```
*Format plat v1 : tableau direct sans enveloppe data/meta, sans category_nom ni organizer_email.*

### Partie 3 — 404 JSON (Mahery — events)

```bash
$ curl -i http://localhost:8000/api/v1/events/99999
HTTP/1.1 404 Not Found
{ "error": "Événement non trouvé" }

$ curl -i http://localhost:8000/api/v1/inconnu
HTTP/1.1 404 Not Found
{ "error": "Route non trouvée" }

$ curl -i http://localhost:8000/api/v1/events/5   (deleted_at rempli via sqlite)
HTTP/1.1 404 Not Found
{ "error": "Événement non trouvé" }
```

### Partie 4 — POST / PUT / DELETE (Mahery — events)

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
*Vérifié dans /events : l'événement créé apparaît, puis disparaît après suppression.*

### Partie 5 — Validation (400)

```bash
$ curl -i -X POST http://localhost:8000/api/v1/events -H "Content-Type: application/json" \
  -d '{"titre":"","date_debut":"2027-04-01 10:00","capacite":50,"prix":1000,"category_id":1}'
HTTP/1.1 400 Bad Request
{ "erreur": "titre : Le titre est requis" }
```
*Validation partagée via Event::valider, format v1 : { "erreur": "champ : message" }*

### Partie 7 — Liste v2 avec pagination et filtre

```bash
$ curl -s "http://localhost:8000/api/v2/events?page=1&limite=2"
{ "data": [ { "id": 5, "titre": "...", "date_evenement": "...", "prix": { "valeur": 1000, "devise": "MGA" } }, ... ],
  "meta": { "page": 1, "limite": 2, "total": 7, "total_pages": 4 } }

$ curl -s "http://localhost:8000/api/v2/events?statut=publie"
{ "data": [ ... ], "meta": { "page": 1, "limite": 10, "total": 5, "total_pages": 1 } }
```
*Format v2 : enveloppe data/meta, date_evenement, prix objet, pagination et filtres.*

### Partie 8 — En-têtes de dépréciation sur la v1

(commande + en-têtes reçus)

---

## 3. Questions de réflexion (Partie 7)

*Pourquoi n'est-il pas nécessaire de dupliquer le SQL entre la v1 et la v2 ?*

Parce que les contrôleurs v1 et v2 peuvent utiliser le même modèle (Event) qui contient la logique SQL. Seule la présentation (format JSON via presenter) change.

*Où modifier le code si une nouvelle règle de validation apparaît ? Combien de fichiers sont concernés ?*

Il faut modifier la méthode statique `Event::valider()` dans le modèle. Les contrôleurs v1 et v2 utilisent cette même méthode de validation, donc un seul fichier suffit.

*Quel changement du cahier aurait pu être ajouté à la v1 sans la casser ? Pourquoi ne l'a-t-on pas fait ?*

L'ajout de filtres supplémentaires (ex: ?organizer_id=) aurait pu être compatible car c'est un paramètre facultatif. On ne l'a pas fait pour garder la v1 simple et minimale, et pour montrer la différence de format entre v1 et v2.

---

## 4. Exercice de la partie 6 : classement des changements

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

L'API renvoie `{"data": [], "meta": {"current_page": 1, "per_page": 5, "total_items": 0, "total_pages": 1}}`. C'est du JSON valide car la structure est correcte avec un tableau vide.

*Partie 7 — Pourquoi n'est-il pas nécessaire de dupliquer le SQL entre la v1 et la v2 ?*

Parce que les contrôleurs v1 et v2 peuvent utiliser le même modèle (Event) qui contient la logique SQL. Seule la présentation (format JSON) change.

*Partie 7 — Où modifier le code si une nouvelle règle de validation apparaît ? Combien de fichiers sont concernés ?*

Il faut modifier le validateur (EventValidator) et éventuellement le modèle si la règle touche la base de données. Les contrôleurs v1 et v2 utilisent le même validateur, donc un seul fichier suffit.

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
| Partie 2 | Route API retournait 404 au lieu de JSON | Le fichier routes utilisait $app au lieu de $router, corrigé pour utiliser $router->group() |
| Partie 3 | Les erreurs 404 API renvoyaient du HTML | Ajouté un handler notFound dans bootstrap.php qui détecte /api/ et renvoie du JSON |
| | | |

---

## 7. Usage de l'IA

L'IA est autorisée. Notez chaque usage significatif.

| Partie | Outil utilisé | Demande formulée (résumé) | Réponse utilisée telle quelle, adaptée ou rejetée ? | Vérification faite (test, lecture, curl) |
|--------|---------------|---------------------------|------------------------------------------------------|-------------------------------------------|
| Partie 2 | Cascade (Claude) | Créer EventControllerV1 avec méthodes index et show pour API JSON | Adaptée : modifié pour utiliser le modèle Event existant au lieu de dupliquer le SQL | Testé avec curl sur /api/v1/events et /api/v1/events/1 |
| Partie 3 | Cascade (Claude) | Ajouter handler 404 JSON pour les routes API | Adaptée : ajouté détection de /api/ dans l'URI pour différencier API et web | Testé avec curl sur /api/v1/inconnu |
| | | | | |

Question : citez une proposition de l'IA que vous avez dû corriger, et expliquez l'erreur.

L'IA a suggéré d'utiliser `$app->group()` dans le fichier de routes API, mais cela ne fonctionnait pas car la variable `$app` n'était pas disponible. J'ai corrigé en utilisant `$router->group()` qui est la variable passée par bootstrap.php.

---

## 8. Répartition du travail dans le binôme

| Membre | Parties principalement réalisées | Parties relues ou testées pour l'autre |
|--------|----------------------------------|----------------------------------------|
| Mahery (4546) | API events (v1) : GET, erreurs 404, handlers JSON | Testé les routes participants de Sedra |
| Sedra (4141) | API participants (v1) : GET, erreurs 404 | Testé les routes events de Mahery |

---

## 9. Bilan

*Trois notions retenues :*

1. Le versionnement d'API permet d'évoluer sans casser les clients existants
2. Les handlers d'erreur globaux (error, notFound) peuvent détecter le contexte (API vs web) pour adapter le format de réponse
3. La séparation entre modèle (logique métier/SQL) et contrôleur (présentation) permet de réutiliser le même code entre différentes versions d'API

*Une chose à améliorer dans votre API si vous aviez deux heures de plus :*

Ajouter l'authentification par token (JWT ou API key) pour sécuriser les endpoints POST/PUT/DELETE et limiter l'accès aux données sensibles.
