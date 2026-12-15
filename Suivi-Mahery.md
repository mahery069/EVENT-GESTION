# Suivi API v1 - Mahery

## Partie 2 — Lecture v1

### Preuve curl -i GET /api/v1/events

```bash
$ curl -i http://localhost:8000/api/v1/events
HTTP/1.1 200 OK
Host: localhost:8000
Date: Tue, 15 Dec 2026 08:57:06 GMT
Connection: close
X-Powered-By: PHP/8.3.6
Set-Cookie: PHPSESSID=rel29dksjf3gldc4q75kvpep4a; path=/
Expires: Thu, 19 Nov 1981 08:52:00 GMT
Cache-Control: no-store, no-cache, must-revalidate
Pragma: no-cache
Content-Type: application/json

{"data":[{"id":5,"titre":"Test Transitions","description":null,"date_debut":"2026-12-21 09:35:18","lieu":"Lieu test","capacite":50,"prix":1000,"statut":"publie","category_id":1,"organizer_id":3,"deleted_at":null,"category_nom":"Conférence","organizer_email":"maheryharison20@gmail.com"},{"id":1,"titre":"Conférence sur le numérique","description":"Introduction au numérique pour les petites structures","date_debut":"2027-01-20 09:00","lieu":"Antananarivo","capacite":100,"prix":20000,"statut":"publie","category_id":1,"organizer_id":3,"deleted_at":null,"category_nom":"Conférence","organizer_email":"maheryharison20@gmail.com"},{"id":2,"titre":"Formation Flight PHP","description":"Atelier pratique de deux jours","date_debut":"2027-02-05 08:30","lieu":"Antananarivo","capacite":30,"prix":50000,"statut":"publie","category_id":2,"organizer_id":3,"deleted_at":null,"category_nom":"Formation","organizer_email":"maheryharison20@gmail.com"},{"id":3,"titre":"Concert de fin d'année","description":"Soirée musicale","date_debut":"2027-02-27 18:00","lieu":"Antsirabe","capacite":200,"prix":15000,"statut":"publie","category_id":3,"organizer_id":3,"deleted_at":null,"category_nom":"Concert","organizer_email":"maheryharison20@gmail.com"},{"id":4,"titre":"Séminaire de gestion","description":"Gestion de projet en équipe","date_debut":"2027-03-12 09:00","lieu":"Toamasina","capacite":50,"prix":30000,"statut":"brouillon","category_id":5,"organizer_id":3,"deleted_at":null,"category_nom":"Séminaire","organizer_email":"maheryharison20@gmail.com"}],"meta":{"current_page":1,"per_page":5,"total_items":5,"total_pages":1}}
```

### Preuve curl -i GET /api/v1/events/@id

```bash
$ curl -i http://localhost:8000/api/v1/events/1
HTTP/1.1 200 OK
Host: localhost:8000
Date: Tue, 15 Dec 2026 08:57:12 GMT
Connection: close
X-Powered-By: PHP/8.3.6
Set-Cookie: PHPSESSID=2lr4deitsesb71svgkqbm55ego; path=/
Expires: Thu, 19 Nov 1981 08:52:00 GMT
Cache-Control: no-store, no-cache, must-revalidate
Pragma: no-cache
Content-Type: application/json

{"data":{"id":1,"titre":"Conférence sur le numérique","description":"Introduction au numérique pour les petites structures","date_debut":"2027-01-20 09:00","lieu":"Antananarivo","capacite":100,"prix":20000,"statut":"publie","category_id":1,"organizer_id":3,"deleted_at":null,"category_nom":"Conférence","organizer_email":"maheryharison20@gmail.com"}}
```

### Réponses aux questions de la partie 2

**Liste vide :**
Si la liste est vide, l'API retourne un tableau vide dans `data` et les métadonnées indiquent `total_items: 0`.

**Différences avec la page web :**
- L'API retourne du JSON brut sans HTML/CSS
- L'API inclut des métadonnées de pagination (current_page, per_page, total_items, total_pages)
- L'API ne contient pas de navigation, filtres visuels ou layout
- L'API est conçue pour être consommée par des applications (mobile, frontend séparé) tandis que la page web est pour les utilisateurs humains

---

## Partie 3 — Codes HTTP et erreurs JSON

### Preuve curl -i GET /api/v1/events/99999 → 404 JSON

```bash
$ curl -i http://localhost:8000/api/v1/events/99999
HTTP/1.1 404 Not Found
Host: localhost:8000
Date: Tue, 15 Dec 2026 08:59:34 GMT
Connection: close
X-Powered-By: PHP/8.3.6
Set-Cookie: PHPSESSID=f6pt6s09j6oj3hrllfc9im07a8; path=/
Expires: Thu, 19 Nov 1981 08:52:00 GMT
Cache-Control: no-store, no-cache, must-revalidate
Pragma: no-cache
Content-Type: application/json

{"error":"Événement non trouvé"}
```

### Preuve curl -i GET /api/v1/inconnu → 404 JSON (socle)

```bash
$ curl -i http://localhost:8000/api/v1/inconnu
HTTP/1.1 404 Not Found
Host: localhost:8000
Date: Tue, 15 Dec 2026 09:00:24 GMT
Connection: close
X-Powered-By: PHP/8.3.6
Set-Cookie: PHPSESSID=27s6ecgllnorgvfd6tm3qb0isu; path=/
Expires: Thu, 19 Nov 1981 08:52:00 GMT
Cache-Control: no-store, no-cache, must-revalidate
Pragma: no-cache
Content-Type: application/json

{"error":"Route non trouvée"}
```

### Preuve événement supprimé logiquement (deleted_at) → 404

```bash
# Marquer l'événement ID 5 comme supprimé
$ sqlite3 app/database.sqlite "UPDATE events SET deleted_at = datetime('now') WHERE id = 5;"

# Tester l'accès via l'API
$ curl -i http://localhost:8000/api/v1/events/5
HTTP/1.1 404 Not Found
Host: localhost:8000
Date: Tue, 15 Dec 2026 09:01:11 GMT
Connection: close
X-Powered-By: PHP/8.3.6
Set-Cookie: PHPSESSID=dnri59hkm9kgpmajaj9tt1jlto; path=/
Expires: Thu, 19 Nov 1981 08:52:00 GMT
Cache-Control: no-store, no-cache, must-revalidate
Pragma: no-cache
Content-Type: application/json

{"error":"Événement non trouvé"}

# Restaurer l'événement
$ sqlite3 app/database.sqlite "UPDATE events SET deleted_at = NULL WHERE id = 5;"
```

**Note :** Le modèle `Event` a déjà la clause `WHERE deleted_at IS NULL` dans sa méthode `find()`, donc les événements supprimés logiquement sont automatiquement ignorés et retournent 404.
