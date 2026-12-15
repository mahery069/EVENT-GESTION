# Suivi — TP Webservices REST avec versions

**Binôme** : Mahery (ETU 4546) · Sedra (ETU 4141)
**Classe / promotion** : ………………………………………………
**Dépôt Git** : https://github.com/mahery069/EVENT-GESTION.git

> Remplissez ce fichier au fil du TP, après chaque partie. Il sera récupéré en fin de séance.
> Statuts possibles : `À faire` · `En cours` · `Fait` · `Bloqué`

---

## 1. Avancement

| Partie | Intitulé | Statut | Temps passé (min) | Commit (hash court) |
|--------|----------|--------|-------------------|---------------------|
| 0 | Préparation (socle commun) | Fait | 15 | 5951ce0 |
| 1 | Isoler le modèle | Fait | 20 (chacun) | Sedra : 6e63e35 · Mahery : … |
| 2 | Première route API v1 | Fait | 15 (chacun) | Sedra : 03d844c · Mahery : … |
| 3 | Codes HTTP et erreurs JSON | À faire | | |
| 4 | POST, PUT, DELETE | À faire | | |
| 5 | Validation et format d'erreur v1 | À faire | | |
| 6 | Pourquoi versionner (exercice) | À faire | | |
| 7 | Version 2 | À faire | | |
| 8 | Dépréciation de la v1 | À faire | | |
| 9 | Documentation | À faire | | |
| 10 | Facultatif | À faire | | |

---

## 2. Preuves de fonctionnement

Collez, pour chaque partie terminée, la commande `curl` utilisée et les premières lignes de la réponse (code de statut compris).

### Partie 2 — `GET /api/v1/participants` (Sedra)

```
$ curl -i http://localhost:8000/api/v1/participants
HTTP/1.1 200 OK
Content-Type: application/json
[ { "id": 1, "user_id": 1, "nom": "Rakoto Jean", "email": "...", "telephone": "034 00 000 01", "date_creation": "2026-12-15 06:56:02" }, ... ]

$ curl -i http://localhost:8000/api/v1/participants/1
HTTP/1.1 200 OK
Content-Type: application/json
{ "id": 1, "user_id": 1, "nom": "Rakoto Jean", ... }
```

*(Mahery : même chose avec `GET /api/v1/events` — coller sa preuve ici)*

### Partie 3 — 404 JSON

```
(commande + réponse)
```

### Partie 4 — POST / PUT / DELETE

```
(commandes + codes de statut obtenus)
```

### Partie 5 — Validation (400)

```
(commande + réponse)
```

### Partie 7 — Liste v2 avec pagination et filtre

```
(commande + réponse)
```

### Partie 8 — En-têtes de dépréciation sur la v1

```
(commande + en-têtes reçus)
```

---

## 3. Exercice de la partie 6 : classement des changements

| # | Changement | Compatible ou cassant | Justification (1 phrase) |
|---|------------|-----------------------|--------------------------|
| 1 | Ajouter le champ `email` | | |
| 2 | Renommer `date_cmd` en `date_commande` | | |
| 3 | Passer `montant` à un objet `{valeur, devise}` | | |
| 4 | Ajouter le paramètre facultatif `?statut=` | | |
| 5 | Entourer la liste d'un objet `{ "data": [...] }` | | |
| 6 | Renvoyer 404 au lieu d'une liste vide | | |

---

## 4. Questions de réflexion

**Partie 2 — Que renvoie l'API quand la table est vide ? Est-ce du JSON valide ?**

…

**Partie 7 — Pourquoi n'est-il pas nécessaire de dupliquer le SQL entre la v1 et la v2 ?**

…

**Partie 7 — Où modifier le code si une nouvelle règle de validation apparaît ? Combien de fichiers sont concernés ?**

…

**Partie 7 — Quel changement du cahier aurait pu être ajouté à la v1 sans la casser ? Pourquoi ne l'a-t-on pas fait ?**

…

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
| | | |
| | | |
| | | |

---

## 7. Usage de l'IA

L'IA est autorisée. Notez chaque usage significatif.

| Partie | Outil utilisé | Demande formulée (résumé) | Réponse utilisée telle quelle, adaptée ou rejetée ? | Vérification faite (test, lecture, curl) |
|--------|---------------|---------------------------|------------------------------------------------------|-------------------------------------------|
| Socle commun | Devin | Creer Reponse.php, DeprecationMiddleware.php, routes.php | Adaptee : j'ai ajoute les return apres Flight::json() et cree la vue 404 | curl /api/inconnu -> 404 JSON |
| v1 participants | Devin | Generer controller + presenter v1 | Adaptee : ajout de date_creation dans Participant::find() | GET /api/v1/participants -> 200 |
| v2 participants | Devin | Generer controller + presenter v2, pagination, erreurs | Adaptee : j'ai verifie que le modele existant suffisait, pas de SQL duplique | tests/v2_participants.sh -> 23 PASS |
| Scripts de test | Devin | Ecrire les scripts bash v1/v2 | Utilisee telle quelle apres relecture | bash tests/*.sh |
| *(Mahery : remplir sa ligne)* | | | | |

Question : citez une proposition de l'IA que vous avez dû corriger, et expliquez l'erreur.

Pour la v2, l'IA m'a propose de recopier les memes methodes SQL dans le controller v2 "pour aller plus vite". J'ai refuse car le TP demande de partager le modele entre v1 et v2 — sinon la preuve de non-regression ne veut plus rien dire. J'ai garde le meme Participant et ParticipantService pour les deux versions, seuls les presenters different. Autre exemple : l'IA avait mis la route /api/v2 dans le meme groupe que v1 avec le middleware de deprecation — j'ai separe les groupes pour que v2 n'ait pas les en-tetes Deprecation.

---

## 8. Répartition du travail dans le binôme

| Membre | Parties principalement réalisées | Parties relues ou testées pour l'autre |
|--------|----------------------------------|----------------------------------------|
| | | |
| | | |

---

## 9. Bilan

**Trois notions retenues :**

1. …
2. …
3. …

**Une chose à améliorer dans votre API si vous aviez deux heures de plus :**

…


