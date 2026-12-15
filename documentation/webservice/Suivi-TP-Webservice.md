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
| 7 | Version 2 | Fait | 45 (chacun) | Sedra : 1b18e28 · Mahery : 9a550ba |
| 8 | Dépréciation de la v1 | Fait | 15 (chacun) | Sedra : cc97630 · Mahery : 9bc514c |
| 9 | Documentation | Fait | 20 (chacun) | Sedra : en cours · Mahery : cf15ca9 |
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

L'IA est autorisee (ChatGPT, Claude, Devin). Voici les usages significatifs des deux membres. On ne lui a pas fait confiance aveuglement : chaque fichier a ete relu et chaque route testee avec curl avant de valider.

| Partie | Outil utilise | Demande (resume) | Reponse utilisee telle quelle, adaptee ou rejetee ? | Verification faite |
|--------|---------------|------------------|------------------------------------------------------|-------------------|
| Socle commun | Devin | Creer Reponse.php, DeprecationMiddleware.php, routes.php | Adaptee : j'ai ajoute les return apres Flight::json() et cree la vue 404 manquante | curl /api/inconnu -> 404 JSON |
| v1 participants | Devin | Generer controller + presenter v1 | Adaptee : ajout de date_creation dans Participant::find() | GET /api/v1/participants -> 200 |
| v2 participants | Devin | Generer controller + presenter v2, pagination, erreurs | Adaptee : verifie que le modele existant suffisait, pas de SQL duplique | tests/v2_participants.sh -> 23 PASS |
| Scripts de test | Devin | Ecrire les scripts bash v1/v2 | Utilisee telle quelle apres relecture | bash tests/*.sh |
| Modele Event | ChatGPT | Expliquer comment isoler le modele Event sans casser le web | Adaptee : j'ai garde les methodes existantes et ajoute juste ce qu'il manquait | pages /events toujours OK |
| v1 events | Claude | Generer controller + routes events v1 | Adaptee : corrige le format pour la v1 (format plat, pas d'enveloppe) | curl /api/v1/events -> 200 |
| v2 events | Devin | Generer controller + presenter v2, enveloppe, prix en objet | Adaptee : j'ai verifie que le prix devient {valeur, devise} et pas un nombre | tests/v2_events.sh |
| Scripts de test | ChatGPT | Ecrire les scripts bash v1/v2 events | Utilisee telle quelle apres relecture | bash tests/v1_events.sh + v2_events.sh |
| Merge | Claude | Expliquer le conflit bootstrap.php apres le merge ws-mahery | Utilisee comme aide : j'ai relu le diff et remis les require manquants moi-meme | curl /api/v1/participants -> 200 |

**Question : des propositions de l'IA qu'on a du corriger.**

Pour la v2, l'IA m'a propose de recopier les memes methodes SQL dans le controller v2 "pour aller plus vite". J'ai refuse parce que le TP demande de partager le modele entre v1 et v2, sinon la preuve de non-regression ne veut plus rien dire. J'ai garde le meme Participant et ParticipantService pour les deux versions, seuls les presenters different. Autre exemple : l'IA avait mis la route /api/v2 dans le meme groupe que v1 avec le middleware de deprecation, j'ai separe les groupes pour que v2 n'ait pas les en-tetes Deprecation. Pour Mahery : l'IA lui avait propose de renvoyer le prix comme un simple nombre dans la v2, il a corrige en objet {valeur, devise} comme le demande le cahier, et de remettre la v1 en format plat sans enveloppe apres qu'il s'en etait rendu compte. On a aussi verifie nous-memes tous les codes HTTP avec curl -i et relance les scripts de test avant de valider.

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


