# API — Participants

API REST JSON **ouverte, sans authentification** pour les participants.
Deux versions cohabitent : v1 (depreciee) et v2 (courante).

| Version | Base | Statut |
|---|---|---|
| v1 | `/api/v1/participants` | Depreciee (en-tetes `Deprecation`, `Sunset`, `Link`) |
| v2 | `/api/v2/participants` | Courante |

---

## v1 — format historique

### `GET /api/v1/participants`

Liste les participants non supprimes. Reponse : tableau JSON.

```bash
curl http://localhost:8000/api/v1/participants
```

```json
[
  { "id": 1, "user_id": 1, "nom": "Rakoto Jean", "email": "...", "telephone": "034 00 000 01", "date_creation": "2026-12-15 06:56:02" }
]
```

### `GET /api/v1/participants/{id}`

Un participant, ou `404` : `{ "erreur": "Participant introuvable" }`.

### `POST /api/v1/participants`

Cree un participant. Corps JSON : `{ "nom", "email", "telephone" }`.

- `201` + en-tete `Location: /api/v1/participants/{id}`
- `400` si invalide : `{ "erreur": "champ : message" }`
- `409` si l'email existe deja (conflit)

### `PUT /api/v1/participants/{id}`

Modifie un participant. `200`, `400`, `404`.

### `DELETE /api/v1/participants/{id}`

Suppression logique. `204` sans corps ; `404` si inexistant ; `409` si inscriptions actives.

> `mot_de_passe` n'est jamais expose : cette API ne touche pas la table `users`.

---

## v2 — format enrichi

### `GET /api/v2/participants`

Enveloppe `{ data, meta }` + pagination et filtre.

Parametres : `?page=1&limite=20` · `?recherche=` (nom, email ou telephone)

```bash
curl "http://localhost:8000/api/v2/participants?page=1&limite=2&recherche=Rakoto"
```

```json
{
  "data": [
    {
      "id": 1,
      "nom": "Rakoto Jean",
      "contact": { "email": "...", "telephone": "034 00 000 01" },
      "date_inscription": "2026-12-15 06:56:02"
    }
  ],
  "meta": { "total": 8, "page": 1, "limite": 2 }
}
```

### `GET /api/v2/participants/{id}`

Un participant, meme forme, ou `404` structure.

### `POST /api/v2/participants` · `PUT /api/v2/participants/{id}` · `DELETE /api/v2/participants/{id}`

Memes operations que la v1 avec le format d'erreur v2 :

```json
{ "erreur": { "code": "VALIDATION", "message": "Donnees invalides", "champs": { "nom": "..." } } }
```

Codes : `VALIDATION` (400), `CONFLICT` (409, email deja pris ou suppression impossible), `NOT_FOUND` (404).

---

## Tableau v1 / v2

| Aspect | v1 | v2 |
|---|---|---|
| Liste | tableau `[...]` | `{ "data": [...], "meta": {...} }` |
| Date | `date_creation` | `date_inscription` |
| Contacts | `email`, `telephone` a plat | `contact: { email, telephone }` |
| Pagination | aucune | `?page&limite` + `meta` |
| Filtre | aucun | `?recherche=` |
| Erreur | `{ "erreur": "champ : message" }` | `{ "erreur": { code, message, champs } }` |

## Calendrier

- **Depreciee depuis** : maintenant (en-tete `Deprecation` sur toutes les routes v1)
- **Sunset annonce** : `Sat, 01 Jul 2027 00:00:00 GMT`
- **Successeur** : `/api/v2/participants` (en-tete `Link: rel="successor-version"`)

## Conseils de migration (v1 → v2)

1. Lire `data` au lieu du tableau brut, et `meta` pour la pagination.
2. Remplacer `date_creation` par `date_inscription`.
3. Lire `email`/`telephone` dans `contact`.
4. Gerer `erreur.code`/`erreur.champs` au lieu de `erreur` texte.
5. Passer a `/api/v2/participants` avant le `Sunset`.
