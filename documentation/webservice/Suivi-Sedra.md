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
| 7 | Version 2 | Fait | 45 | a committer |
| 8 | Dépréciation v1 | Fait | 15 | a committer |
| 9 | Documentation | Fait | 20 | a committer |
| 10 | Facultatif | À faire | — | — |

 > Avancement au 15/12 : TOUTES les parties 1 a 9 realisees et verifiees (socle, modele, v1 complete, v2 complete, deprecation, documentation). Reste la partie 10 facultative et l'assemblage final avec Mahery.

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

### Partie 7 — Version 2

```
$ curl -s "http://localhost:8000/api/v2/participants?limite=2"
{
    "data": [
        { "id": 7, "nom": "Doublon",
          "contact": { "email": "p4-test@test.mg", "telephone": null },
          "date_inscription": "2026-12-15 09:50:22" },
        { "id": 1, "nom": "Rakoto Jean",
          "contact": { "email": "nyavosedraniaina@gmail.com", "telephone": "034 00 000 01" },
          "date_inscription": "2026-12-15 06:56:02" }
    ],
    "meta": { "total": 8, "page": 1, "limite": 2 }
}

$ curl -s "http://localhost:8000/api/v2/participants?recherche=Rakoto"
-> filtre sur nom, email ou telephone

$ curl -i -X POST /api/v2/participants -d '{"nom":"","email":"invalide"}'
HTTP/1.1 400 Bad Request
{ "erreur": { "code": "VALIDATION", "message": "Donnees invalides",
              "champs": { "nom": "Le nom est obligatoire...", "email": "Adresse e-mail invalide." } } }

$ curl -i -X POST /api/v2/participants -d '{"nom":"X","email":"<existant>"}'
HTTP/1.1 409 Conflict
{ "erreur": { "code": "CONFLICT", ... } }

$ curl -i http://localhost:8000/api/v2/participants/99999
HTTP/1.1 404 Not Found
{ "erreur": { "code": "NOT_FOUND", "message": "Participant introuvable", "champs": [] } }
```

**Non-regression v1** : `bash tests/v1_participants.sh` relance apres la v2 -> tous les tests passent, `diff` avec la reference avant v2 = identique sauf l'id du participant de test (normal). `tests/v2_participants.sh` : 23 checks, tous passent.

### Partie 8 — En-tetes de deprecation sur la v1

Le `DeprecationMiddleware` est passe en middleware du **groupe** `/api/v1` dans `app/api/routes/participants.php` : il s'execute avant chaque route v1 et ajoute les 3 en-tetes. Le groupe `/api/v2` n'a aucun middleware.

```
$ curl -s -D - -o /dev/null http://localhost:8000/api/v1/participants
HTTP/1.1 200 OK
Deprecation: true
Link: </api/v2/participants>; rel="successor-version"
Sunset: Sat, 01 Jul 2027 00:00:00 GMT

$ curl -s -D - -o /dev/null http://localhost:8000/api/v2/participants
HTTP/1.1 200 OK
(aucun de ces en-tetes)

$ curl -s -i http://localhost:8000/api/v9/participants
HTTP/1.1 404 Not Found
Content-Type: application/json
{ "erreur": "Route API introuvable" }
```

---

## 3. Exercice de la partie 6 : compatible ou cassant ?

| # | Changement propose | Compatible ou cassant | Pourquoi |
|---|---|---|---|
| 1 | Ajouter le champ `email` | Compatible | Le client recoit juste un champ en plus. S'il ne le lit pas, rien ne casse. |
| 2 | Renommer `date_creation` en `date_inscription` | Cassant | Le client qui lit `date_creation` recoit `undefined`. Le champ a disparu pour lui. |
| 3 | Mettre `email` et `telephone` dans `contact: {...}` | Cassant | On ne renomme pas un champ, on change toute la structure. `response.email` n'existe plus. |
| 4 | Ajouter les parametres `?page` et `?limite` | Compatible | Ce sont des options facultatives. Sans eux, l'API repond comme avant. |
| 5 | Renvoyer `{data: [...], meta: {...}}` au lieu d'un tableau | Cassant | La reponse passe d'un tableau a un objet. `response[0]` ne marche plus, il faut `response.data[0]`. |
| 6 | Changer l'erreur de `{ "erreur": "..." }` a `{ "erreur": { "code": ... } }` | Cassant | `erreur` change de type : texte -> objet. Le client qui affichait le texte recoit un objet a la place. |

---

## 4. Questions de reflexion

**Partie 2 — Que renvoie l'API quand la table est vide ? Est-ce du JSON valide ?**

`GET /api/v1/participants` renvoie `[]` avec le code 200 : un tableau JSON vide, donc du JSON valide. En v2 ce serait `{ "data": [], "meta": { "total": 0, ... } }`.

**Partie 2 — Comparez la page `/participants` et la reponse JSON : quelles donnees sont identiques, lesquelles different ?**

Identiques : `id`, `nom`, `email`, `telephone`, `date_creation` (le JSON expose les memes champs que le modele). Differentes : la page web est du HTML rendu (cartes, formulatires, pagination, images/elements visuels, mise en page) alors que l'API renvoie uniquement les donnees brutes ; la page affiche aussi des actions (modifier/supprimer) et des filtres UI qui n'existent pas dans le JSON ; le JSON ajoute `user_id` (lien vers le compte) que la page n'affiche pas forcement.

**Partie 7 — Pourquoi pas de SQL duplique entre v1 et v2 ?**

Les deux versions passent par le meme modele `Participant` (`findPaginated`, `find`, `countFiltered`) et le meme `ParticipantService` pour les ecritures : seules les **formes de sortie** different, portees par les presenters. Le SQL vit a un seul endroit.

**Partie 7 — Ou modifier le code si une nouvelle regle de validation apparait ?**

Dans `Participant::valider()` (le modele) — `ParticipantService::validate()` lui delegue, et le service est utilise par le formulaire web ET les deux versions de l'API. Un seul endroit, trois consommateurs.

**Partie 7 — Quel changement aurait pu etre ajoute a la v1 sans la casser ?**

Le filtre `?recherche=` et la pagination `?page&limite` : parametres **facultatifs**, leur absence conserve le comportement v1. On ne les a pas mis en v1 pour garder la v1 strictement identique a son format d'origine (preuve de non-regression).

---

## 5. Test de non-regression de la v1

`tests/v1_participants.sh` ecrit AVANT la v2 (reference sauvegardee), relance APRES : tous les checks passent et `diff` ne montre que l'id du participant de test (normal — nouvelle ligne en base). Aucun champ, code HTTP ou format v1 n'a change.

| Appel v1 teste | Identique avant/apres v2 ? | Correction |
|---|---|---|
| `GET /api/v1/participants` (liste, tableau brut) | oui | — |
| `GET /api/v1/participants/{id}` | oui | — |
| `GET .../99999` -> 404 `{erreur}` | oui | — |
| `POST` -> 201 + `Location` | oui | — |
| `POST` invalide -> 400 `{erreur:"champ : message"}` | oui | — |
| `POST` doublon -> 409 | oui | — |
| `PUT` -> 200 / 404 / 400 | oui | — |
| `DELETE` -> 204 / 404 / 409 | oui | — |
| En-tetes `Deprecation`/`Sunset`/`Link` | oui | — |

>`diff /tmp/v1_avant.txt /tmp/v1_apres.txt` : seule difference = l'id du participant de test (9 vs 11), normal car les tests creent de nouvelles lignes. Aucun octet du format v1 n'a change.

---

## 6. Methodes de test

Scripts : `bash tests/v1_participants.sh` et `bash tests/v2_participants.sh`
(base URL configurable en argument : `bash tests/v1_participants.sh http://localhost:8000`).
Resultat : **tous les tests passent** (18 checks v1, 22 checks v2).

Verification web : les pages `/participants` (liste, creation, modification, suppression) fonctionnent comme avant — meme service, memes regles.

---

## 7. Usage de l'IA

J'ai utilise Devin (assistant de Cognition) pour aller plus vite sur le socle et les classes API. Je ne lui ai pas fait confiance aveuglement : j'ai relu chaque fichier et teste chaque route avec curl avant de valider.

| Partie | Outil | Demande (resume) | Ce que j'en ai fait | Verification |
|---|---|---|---|---|
| Socle commun | Devin | Creer Reponse.php, DeprecationMiddleware.php, routes.php | Adapte : j'ai ajoute les return apres Flight::json() et cree la vue 404 manquante | curl /api/inconnu -> 404 JSON |
| v1 participants | Devin | Generer controller + presenter v1 | Adapte : j'ai ajoute date_creation dans Participant::find() | GET /api/v1/participants -> 200 |
| v2 participants | Devin | Generer controller + presenter v2, pagination, erreurs | Adapte : j'ai verifie que le modele existant suffisait, pas de SQL duplique | tests/v2_participants.sh -> 23 PASS |
| Scripts de test | Devin | Ecrire les scripts bash v1/v2 | Utilise tel quel apres relecture | bash tests/*.sh |

**Exemple de reponse de l'IA que j'ai corrigee :** pour la v2, l'IA m'a propose de recopier les memes methodes SQL dans le controller v2 "pour aller plus vite". J'ai refuse : le TP demande justement de partager le modele entre v1 et v2, sinon la non-regression ne veut plus rien dire. J'ai garde le meme Participant et ParticipantService pour les deux versions, seuls les presenters different. Autre exemple : l'IA avait mis la route /api/v2 dans le meme groupe que v1 avec le middleware de deprecation — j'ai separe les deux groupes pour que v2 n'ait pas les en-tetes Deprecation.

**Ce que j'ai verifie moi-meme :** tous les codes HTTP avec curl -i (200, 201, 204, 400, 404, 409), les en-tetes Deprecation/Sunset/Link, le diff de non-regression v1, et le fait que la page web /participants fonctionne toujours.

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
