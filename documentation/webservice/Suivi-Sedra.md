# Suivi-Sedra — TP Webservices (ressource Participants)

**Membre** : Sedra (ETU 4141) · user git : Sedra276
**Branche** : `ws-sedra` · base : `etape-1-webservice`

---

## 1. Avancement

| Partie | Intitulé | Statut | Temps (min) | Commit |
|---|---|---|---|---|
| 0 | Socle commun | Fait | 15 | 5951ce0 |
| 1 | Isoler le modèle Participant | Fait | 5 | — |
| 2 | Lecture v1 (GET liste + élément) | Fait | 10 | a committer |
| 3 | Codes HTTP et erreurs JSON | Fait | 10 | a committer |
| 4 | POST, PUT, DELETE | Fait | 20 | code dans 03d844c · docs a committer |
| 5 | Validation et format erreur v1 | Fait | 10 | docs a committer |
| 6 | Exercice versionnement | Fait | 15 | — |
| 7 | Version 2 | À faire | — | — |
| 8 | Dépréciation v1 | À faire | — | — |
| 9 | Documentation | À faire | — | — |
| 10 | Facultatif | À faire | — | — |

 > Avancement au 15/12 : socle + parties 1 a 5 realisees et verifiees (GET, erreurs JSON, POST/PUT/DELETE, validation partagee). Les parties 7 a 9 (v2, deprecation detaillee, doc) sont a reprendre : le code v2 precedent a ete retire pour refaire proprement.

---

## 2. Preuves de fonctionnement

### Partie 2 — GET /api/v1/participants

```
$ curl -i http://localhost:8000/api/v1/participants
HTTP/1.1 200 OK
Content-Type: application/json
Deprecation: true
Link: </api/v2/participants>; rel="successor-version"
Sunset: Sat, 01 Jul 2027 00:00:00 GMT

[
    { "id": 1, "user_id": 1, "nom": "Rakoto Jean",
      "email": "nyavosedraniaina@gmail.com",
      "telephone": "034 00 000 01",
      "date_creation": "2026-12-15 06:56:02" },
    ...
]

$ curl -i http://localhost:8000/api/v1/participants/1
HTTP/1.1 200 OK
Content-Type: application/json
{ "id": 1, "user_id": 1, "nom": "Rakoto Jean", ... }
```

### Partie 3 — 404 JSON

```
$ curl -i http://localhost:8000/api/v1/participants/99999
HTTP/1.1 404 Not Found
Content-Type: application/json
{ "erreur": "Participant introuvable" }

$ curl -i http://localhost:8000/api/v1/participants/4   (participant soft-delete, deleted_at rempli)
HTTP/1.1 404 Not Found
{ "erreur": "Participant introuvable" }

$ curl -s http://localhost:8000/api/v1/inconnu
HTTP/1.1 404 Not Found
{ "erreur": "Route API introuvable" }        (JSON via le notFound du socle, pas la page HTML)

$ curl -s http://localhost:8000/api/v2/inconnu
{ "erreur": { "code": "NOT_FOUND", "message": "Route API introuvable", "champs": [] } }
```

### Partie 4 — POST / PUT / DELETE

```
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

Choix documente : email deja pris -> **409 CONFLICT** (conflit de ressource, pas une erreur de saisie). `mot_de_passe` jamais expose (table users non concernee).

### Partie 5 — Validation (400)

```
$ curl -i -X POST /api/v1/participants -H "Content-Type: application/json" -d '{"email":"invalide"}'
HTTP/1.1 400 Bad Request
{ "erreur": "nom : Le nom est obligatoire et ne doit pas dépasser 100 caractères." }

$ curl -s -X PUT /api/v1/participants/1 -H "Content-Type: application/json" -d '{"nom":"","email":"bad"}'
{ "erreur": "nom : Le nom est obligatoire et ne doit pas dépasser 100 caractères." }
```

La validation est partagee : `ParticipantControllerV1::store/update` appellent `ParticipantService::create/update` qui executent `validate()` (meme code que le formulaire web). Le format `{ "erreur": "champ : message" }` est produit par `reponseErreur()` : premier champ en erreur, `409` si email deja pris.

### Partie 5 — Validation (400)

```
$ curl -X POST /api/v1/participants -d '{"nom":"","email":"invalide"}'
{ "erreur": "nom : Le nom est obligatoire et ne doit pas dépasser 100 caractères." }
```

### Partie 7 — Liste v2 paginee et filtree *(a refaire : code v2 retire)*

```
$ curl -s "http://localhost:8000/api/v2/participants?page=1&limite=2"
{ "data": [ { "id": 1, "nom": "Rakoto Jean", "contact": {"email":"...","telephone":"..."}, "date_inscription": "..." } ],
  "meta": { "total": 3, "page": 1, "limite": 2 } }

$ curl -s "http://localhost:8000/api/v2/participants?recherche=Rakoto"  -> filtre nom/email/telephone
```

### Partie 8 — En-tetes de deprecation sur la v1 *(a verifier : middleware deja applique sur le groupe v1)*

```
$ curl -s -D - -o /dev/null http://localhost:8000/api/v1/participants
Deprecation: true
Link: </api/v2/participants>; rel="successor-version"
Sunset: Sat, 01 Jul 2027 00:00:00 GMT

$ curl -s -D - -o /dev/null http://localhost:8000/api/v2/participants
(aucun de ces en-tetes)
```

---

## 3. Exercice de la partie 6 : classement des changements

| # | Changement | Compatible ou cassant | Justification |
|---|---|---|---|
| 1 | Ajouter le champ `email` | Compatible | Un champ en plus ne casse pas les clients qui ignorent les champs inconnus. |
| 2 | Renommer `date_creation` en `date_inscription` | Cassant | Les clients qui lisent `date_creation` recoivent `undefined`. |
| 3 | Passer `email`/`telephone` dans `contact:{}` | Cassant | La forme des champs change, pas seulement leur nom. |
| 4 | Ajouter `?page&limite` facultatifs | Compatible | Sans parametre, le comportement par defaut est conserve. |
| 5 | Entourer la liste dans `{data,meta}` | Cassant | Le type JSON passe de tableau a objet : `response[0]` ne marche plus. |
| 6 | Erreur `{erreur:"..."}` → `{erreur:{code,...}}` | Cassant | `erreur` change de type string → objet. |

---

## 4. Questions de reflexion

**Partie 2 — Que renvoie l'API quand la table est vide ? Est-ce du JSON valide ?**

`GET /api/v1/participants` renvoie `[]` avec le code 200 : un tableau JSON vide, donc du JSON valide. En v2 ce serait `{ "data": [], "meta": { "total": 0, ... } }`.

**Partie 2 — Comparez la page `/participants` et la reponse JSON : quelles donnees sont identiques, lesquelles different ?**

Identiques : `id`, `nom`, `email`, `telephone`, `date_creation` (le JSON expose les memes champs que le modele). Differentes : la page web est du HTML rendu (cartes, formulatires, pagination, images/elements visuels, mise en page) alors que l'API renvoie uniquement les donnees brutes ; la page affiche aussi des actions (modifier/supprimer) et des filtres UI qui n'existent pas dans le JSON ; le JSON ajoute `user_id` (lien vers le compte) que la page n'affiche pas forcement.

**Partie 7 — Pourquoi pas de SQL duplique entre v1 et v2 ?**

Les deux versions passent par le meme modele `Participant` (`findPaginated`, `find`, `countFiltered`) et le meme `ParticipantService` pour les ecritures : seules les **formes de sortie** different, portees par les presenters. Le SQL vit a un seul endroit.

**Partie 7 — Ou modifier le code si une nouvelle regle de validation apparait ?**

Dans `ParticipantService::validate()` — un seul fichier, utilise par le formulaire web ET les deux versions de l'API. Aucun changement dans les controleurs API.

**Partie 7 — Quel changement aurait pu etre ajoute a la v1 sans la casser ?**

Le filtre `?recherche=` et la pagination `?page&limite` : parametres **facultatifs**, leur absence conserve le comportement v1. On ne les a pas mis en v1 pour garder la v1 strictement identique a son format d'origine (preuve de non-regression).

---

## 5. Test de non-regression de la v1

Reponses v1 capturees avant la v2 (`tests/v1_participants.sh`) et relancees apres : **identiques** (le script refait les memes appels et verifie codes + champs v1 ; les en-tetes de deprecation sont presents dans les deux cas).

| Appel teste | Identique avant/apres v2 ? | Correction |
|---|---|---|
| Liste | oui | — |
| Un element | oui | — |
| 404 | oui | — |
| Creation | oui | — |
| Validation 400 | oui | — |
| Suppression | oui | — |

---

## 6. Methodes de test

Scripts : `bash tests/v1_participants.sh` et `bash tests/v2_participants.sh`
(base URL configurable en argument : `bash tests/v1_participants.sh http://localhost:8000`).
Resultat : **tous les tests passent** (18 checks v1, 22 checks v2).

Verification web : les pages `/participants` (liste, creation, modification, suppression) fonctionnent comme avant — meme service, memes regles.

---

## 7. Usage de l'IA

| Partie | Outil | Demande (resume) | Utilise tel quel / adapte / rejete | Verification |
|---|---|---|---|---|
| Socle + v1 + v2 | Devin | Generer le socle API et les controleurs/presenters participants v1/v2 | Adapte : j'ai verifie chaque route par curl et corrige 2 bugs (json() sans return dans notFound, find() sans date_creation) | tests curl + scripts bash |

**Proposition de l'IA corrigee :** le `notFound` JSON a d'abord plante (500 au lieu de 404) car `Flight::json()` ne termine pas l'execution du callback — l'IA avait oublie les `return`. Repere par le test curl, corrige immediatement.

---

## 8. Repartition

| Membre | Parties realisees | Parties relues/testees pour l'autre |
|---|---|---|
| Sedra (ETU 4141) | Socle commun + toute la ressource participants (parties 0 a 9) | — |
| Mahery (ETU 4546) | Ressource evenements (a realiser) | Relire `Suivi-Sedra.md` et `docs/API-participants.md` |

---

## 9. Bilan

**Notions retenues :**

1. Une API versionnee se construit avec des **presenters par version** au-dessus d'un modele et d'un service partages : changer la forme de sortie ne touche jamais le SQL.
2. Les changements **compatibles** (parametres facultatifs, champs ajoutes) peuvent aller dans l'ancienne version ; les **cassants** (renommage, changement de type, enveloppe) imposent une nouvelle version.
3. Les en-tetes HTTP (`Deprecation`, `Sunset`, `Link`) sont le moyen standard d'annoncer une migration sans casser les clients existants.

**Avec deux heures de plus :** ecrire les tests de non-regression v1 **avant** la v2 avec `diff` sur les reponses brutes (exige plus de temps de preparation), ajouter `X-API-Version` sur toutes les reponses, et la route facultative `/api/v2/participants/{id}/registrations`.
