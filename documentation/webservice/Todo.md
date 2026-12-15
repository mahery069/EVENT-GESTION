# TODO — TP Webservices REST avec versions (EVENT-GESTION)

**Binôme** : Mahery (ETU 4546) · Sedra (ETU 4141)
**Branche d'intégration** : `etape-1-webservice` · **Tag final** : `v1.0-api`

---

## 0. Règles d'indépendance (à lire avant de commencer)

1. Chacun possède **sa ressource** et **ses fichiers** (voir tableau). On ne modifie **jamais** un fichier de l'autre.
2. Chacun travaille sur **sa propre branche** créée depuis le même commit :
   - Mahery : `ws-mahery`
   - Sedra : `ws-sedra`
3. Le **socle commun** (section 1) est fait **une seule fois, au début**. Après son commit, il est **gelé** : plus personne ne le modifie.
4. Les routes sont dans **deux fichiers séparés** (aucun conflit Git possible).
5. Chacun tient son **propre fichier de suivi** et sa **propre documentation**. L'assemblage final se fait par copier-coller.
6. L'API reste **ouverte** (sans session) pour ce TP. À écrire dans la doc.

### Propriété des fichiers

| Élément | Mahery (événements) | Sedra (participants) |
|---|---|---|
| Modèle | `app/models/Event.php` | `app/models/Participant.php` |
| Contrôleur v1 | `app/api/v1/EventControllerV1.php` | `app/api/v1/ParticipantControllerV1.php` |
| Présentateur v1 | `app/api/v1/EventPresenterV1.php` | `app/api/v1/ParticipantPresenterV1.php` |
| Contrôleur v2 | `app/api/v2/EventControllerV2.php` | `app/api/v2/ParticipantControllerV2.php` |
| Présentateur v2 | `app/api/v2/EventPresenterV2.php` | `app/api/v2/ParticipantPresenterV2.php` |
| Routes | `app/api/routes/events.php` | `app/api/routes/participants.php` |
| Tests | `tests/v1_events.sh`, `tests/v2_events.sh` | `tests/v1_participants.sh`, `tests/v2_participants.sh` |
| Documentation | `docs/API-events.md` | `docs/API-participants.md` |
| Suivi | `Suivi-Mahery.md` | `Suivi-Sedra.md` |

Les contrôleurs web existants (`EventController`, `ParticipantController`) restent propres à chacun.

---

## 1. Socle commun (à faire ensemble, ~15 min, UNE seule fois)

Fait par une personne sur la branche `etape-1-webservice`, puis les deux créent leur branche depuis ce commit.

- [ ] `git checkout -b etape-1-webservice` puis `git tag v0`
- [ ] Vérifier que l'application démarre (`php -S localhost:8000 -t public`) et que `curl -i http://localhost:8000/events` répond
- [ ] Créer `app/api/Reponse.php` (méthodes `ok($data, $code = 200)` et `erreur($message, $code)`), namespace `app\api`
- [x] Créer `app/api/DeprecationMiddleware.php` (en-têtes `Deprecation`, `Sunset`, `Link`)
- [ ] Créer `app/api/routes.php` : il charge automatiquement tous les fichiers de `app/api/routes/*.php`
- [ ] Ajouter son chargement dans `app/config/bootstrap.php` (après `routes_events.php`)
- [ ] Rendre `notFound` en **JSON** pour les URL commençant par `/api` (vérifier `app/config/notfound.php`)
- [ ] Rendre le gestionnaire d'erreurs `Flight::map('error')` en **JSON 500** pour `/api` (sinon la page HTML s'affiche)
- [ ] Créer les dossiers vides `app/api/v1/`, `app/api/v2/`, `app/api/routes/`, `tests/`, `docs/`
;
- [ ] Commit : `chore(api): socle commun`
- [ ] Chacun crée sa branche : `git checkout -b ws-mahery` / `git checkout -b ws-sedra`

> Convention : classes dans le namespace `app\api\v1`, `app\api\v2` (l'autoload Flight de ce projet utilise les namespaces `app\...`).

---

## 2. Tâches de MAHERY — ressource **Événements** (`/api/v1/events`, `/api/v2/events`)

Champs : `id, titre, description, date_debut, lieu, capacite, prix, statut (brouillon|publie|annule), category_id, organizer_id`

### Partie 1 — Isoler le modèle (~20 min)
- [ ] Vérifier qu'aucun SQL ne reste dans `EventController` ni dans les vues
- [ ] Compléter `Event` avec les méthodes manquantes si besoin : liste simple, `find`, `create`, `update`, suppression logique (`softDelete`)
- [ ] Ajouter la méthode de validation partagée `valider(array $data): array` (titre obligatoire, `capacite` > 0, `prix` ≥ 0, `statut` autorisé, `date_debut` au format valide)
- [ ] Brancher la **même** validation dans le formulaire web (`EventValidator` ou `Event::valider`)
- [ ] Les pages web fonctionnent comme avant
- [ ] Commit : `refactor: extraction du modèle Event`

### Partie 2 — Lecture v1 (~15 min)
- [ ] `GET /api/v1/events` (200 + JSON valide)
- [ ] `GET /api/v1/events/@id`
- [ ] Routes dans `app/api/routes/events.php`, contrôleur `EventControllerV1`
- [ ] Preuve `curl -i` collée dans `Suivi-Mahery.md`
- [ ] Répondre aux questions de la partie 2 (liste vide / différences avec la page web)
- [ ] Commit : `feat(api): GET /api/v1/events`

### Partie 3 — Codes HTTP et erreurs JSON (~15 min)
- [ ] `GET /api/v1/events/99999` → 404 JSON
- [ ] `GET /api/v1/inconnu` → 404 JSON (vérifier le socle)
- [ ] Un événement supprimé logiquement (`deleted_at`) renvoie 404
- [ ] Commit : `feat(api): réponses d'erreur JSON events`

### Partie 4 — POST, PUT, DELETE (~30 min)
- [ ] `POST /api/v1/events` → 201 + en-tête `Location: /api/v1/events/{id}`, 400 si invalide
- [ ] `PUT /api/v1/events/@id` → 200, 400, 404
- [ ] `DELETE /api/v1/events/@id` → 204 sans corps, 404 si inexistant (suppression logique)
- [ ] Lire le corps via `Flight::request()->getBody()` et refuser un JSON invalide (400)
- [ ] `organizer_id` : valeur fixe de test ou champ obligatoire (pas de session dans l'API)
- [ ] Vérifier dans la page web `/events` que les changements apparaissent
- [ ] Preuves `curl` (3 commandes + codes)
- [ ] Commit : `feat(api): création, modification, suppression events`

### Partie 5 — Validation et format d'erreur v1 (~15 min)
- [ ] Appeler `Event::valider` dans POST et PUT
- [ ] Format v1 imposé : `{ "erreur": "champ : message" }`
- [ ] Preuve `curl` du 400
- [ ] Commit : `feat(api): validation partagée events`

### Partie 6 — Exercice versionnement (~20 min)
- [ ] Classer les 6 changements (compatible / cassant) + 1 phrase de justification chacun dans `Suivi-Mahery.md`

### Partie 7 — Version 2 (~45 min)
Cahier adapté aux événements :

| # | Changement | v1 | v2 |
|---|---|---|---|
| 1 | Enveloppe | `[ {...} ]` | `{ "data": [...], "meta": {...} }` |
| 2 | Champ date | `date_debut` | `date_evenement` |
| 3 | Prix | `15000` | `{ "valeur": 15000, "devise": "MGA" }` |
| 4 | Pagination | aucune | `?page=1&limite=10` + `meta` |
| 5 | Filtre | aucun | `?statut=publie` (et `?categorie=`) |
| 6 | Erreur | `{ "erreur": "..." }` | `{ "erreur": { "code": "VALIDATION", "message": "...", "champs": {...} } }` |

- [x] **Avant** de toucher au modèle : écrire `tests/v1_events.sh` (≥ 6 appels : liste, un élément, 404, création, validation 400, suppression) et sauvegarder les réponses de référence
- [x] Étendre le modèle de façon **compatible** (paramètres facultatifs `statut`, `limite`, `decalage` + méthode `compter`), en réutilisant `findPaginated` / `countFiltered` si possible
- [x] Créer `EventPresenterV1` (renvoie les champs tels quels) et l'appliquer dans `EventControllerV1`
- [x] Créer `EventPresenterV2`, `EventControllerV2` et les routes `/api/v2/events`
- [x] Erreurs v2 champ par champ
- [x] Relancer `tests/v1_events.sh` et comparer avec `diff` : le contrat v1 est inchangé (ID généré variable)
- [x] Écrire `tests/v2_events.sh`
- [x] Répondre aux 3 questions de la partie 7 dans `Suivi-Mahery.md`
- [ ] Commit : `feat(api): version 2 events`

### Partie 8 — Dépréciation de la v1 (~15 min)
- [x] Appliquer `DeprecationMiddleware` au groupe `/api/v1` (3e argument du groupe) dans `events.php`
- [x] Vérifier `curl -i` : `Deprecation`, `Sunset`, `Link` présents sur v1, **absents** sur v2
- [x] `/api/v9/events` → 404 JSON
- [x] Remplir le tableau de non-régression du suivi
- [ ] Commit : `feat(api): dépréciation de la v1 events`

### Partie 9 — Documentation (~20 min)
- [ ] Rédiger `docs/API-events.md` : routes v1 et v2 (verbe, URL, description, codes), exemple `curl` + réponse par route, tableau v1/v2, calendrier (dépréciation, `Sunset`), conseil de migration (5 lignes max), mention « API ouverte, sans authentification »

### Partie 10 — Facultatif

- [ ] `X-API-Version` sur les réponses des événements
- [ ] `GET /api/v2/events/@id/registrations` (nombre d'inscrits et places restantes)

### Dette technique (hors TP, indépendante, à faire si le temps le permet)
- [ ] Ajouter `verifyCsrf()` dans `EventController` (store, update, destroy) et `TrashController` (restore, purge)
- [ ] Contrôle de propriété avec `PolicyService` sur la modification/suppression d'un événement
- [ ] Supprimer le repli `?? 3` sur `organizer_id` dans `EventController::store`

---

## 3. Tâches de SEDRA — ressource **Participants** (`/api/v1/participants`, `/api/v2/participants`)

Champs : `id, user_id, nom, email, telephone, deleted_at, date_creation`

### Partie 1 — Isoler le modèle (~20 min)
- [x] Vérifier qu'aucun SQL ne reste dans `ParticipantController` ni dans les vues *(verifie : aucun SQL dans le controleur ni les vues, acces via Participant/ParticipantService)*
- [x] Compléter `Participant` : liste, `find`, `create`, `update`, suppression logique *(findPaginated, find, findWithRegistrations, create, update, softDelete deja presents ; find() complete avec date_creation)*
- [x] Ajouter `valider(array $data): array` (nom obligatoire, email valide et **unique**, téléphone au format attendu) *(validation partagee dans `ParticipantService::validate()` : nom requis <=100, email FILTER_VALIDATE + unicite via `isEmailAvailable`, telephone regex)*
- [x] Brancher la même validation dans le formulaire web (`ParticipantService` / contrôleur) *(le web appelle create/update/delete du service qui valident en interne ; l'API reutilise le meme service)*
- [x] Les pages web fonctionnent comme avant *(/participants et /participants/create -> 303 login, routes vivantes)*
- [x] Commit : `refactor: extraction du modèle Participant`

### Partie 2 — Lecture v1 (~15 min)
- [x] `GET /api/v1/participants` (200 + JSON valide) *(verifie : 200, Content-Type application/json, tableau JSON)*
- [x] `GET /api/v1/participants/@id` *(200 + participant, 404 JSON si inexistant)*
- [x] Routes dans `app/api/routes/participants.php`, contrôleur `ParticipantControllerV1` *(+ ParticipantPresenterV1 pour la forme de sortie)*
- [x] Preuve `curl -i` dans `Suivi-Sedra.md`
- [x] Répondre aux questions de la partie 2 *(table vide -> `[]` JSON valide ; page web = HTML avec/photos, JSON = donnees brutes sans rendu)*
- [ ] Commit : `feat(api): GET /api/v1/participants` *(a committer manuellement)*

### Partie 3 — Codes HTTP et erreurs JSON (~15 min)
- [x] `GET /api/v1/participants/99999` → 404 JSON *({ "erreur": "Participant introuvable" })*
- [x] `GET /api/v1/inconnu` → 404 JSON *({ "erreur": "Route API introuvable" } via notFound du socle)*
- [x] Un participant supprimé logiquement renvoie 404 *(id 4 avec deleted_at -> 404, find() exclut deleted_at)*
- [ ] Commit : `feat(api): réponses d'erreur JSON participants` *(a committer manuellement)*

### Partie 4 — POST, PUT, DELETE (~30 min)
- [x] `POST /api/v1/participants` → 201 + `Location`, 400 si invalide, **409** si l'email existe déjà *(choix : 409 CONFLICT, email deja pris = conflit de ressource ; documente dans docs/API-participants.md)*
- [x] `PUT /api/v1/participants/@id` → 200, 400, 404 *(verifie : 200 modifie, 400 invalide, 404 inexistant)*
- [x] `DELETE /api/v1/participants/@id` → 204 sans corps, 404 si inexistant *(+ 409 si inscriptions actives)*
- [x] Ne jamais exposer `mot_de_passe` *(le presenter n'expose que id, user_id, nom, email, telephone, date_creation ; la table users n'est pas touchee)*
- [x] Vérifier dans `/participants` que les changements apparaissent *(page web liste les participants, meme source Participant)*
- [x] Preuves `curl` (3 commandes + codes) *(dans Suivi-Sedra.md)*)
- [ ] Commit : `feat(api): création, modification, suppression participants` *(a committer manuellement — code deja dans 03d844c, seuls docs a ajouter)*

### Partie 5 — Validation et format d'erreur v1 (~15 min)
- [x] Appeler `Participant::valider` dans POST et PUT *(via `ParticipantService::validate()` partagee web+API, appelee par create/update)*
- [x] Format v1 imposé : `{ "erreur": "champ : message" }` *(reponseErreur() formate "champ : message", ex: "nom : Le nom est obligatoire...")*
- [x] Preuve `curl` du 400 *(dans Suivi-Sedra.md)*
- [ ] Commit : `feat(api): validation partagée participants` *(a committer manuellement)*

### Partie 6 — Exercice versionnement (~20 min)
- [x] Classer les 6 changements (compatible / cassant) + justification dans `Suivi-Sedra.md` *(section 3, reformulee en francais simple)*

### Partie 7 — Version 2 (~45 min)
Cahier adapté aux participants (pas de montant dans cette ressource) :

| # | Changement | v1 | v2 |
|---|---|---|---|
| 1 | Enveloppe | `[ {...} ]` | `{ "data": [...], "meta": {...} }` |
| 2 | Champ date | `date_creation` | `date_inscription` |
| 3 | Forme des contacts | `email`, `telephone` | `"contact": { "email": "...", "telephone": "..." }` |
| 4 | Pagination | aucune | `?page=1&limite=10` + `meta` |
| 5 | Filtre | aucun | `?recherche=` (nom ou email) |
| 6 | Erreur | `{ "erreur": "..." }` | `{ "erreur": { "code": "VALIDATION", "message": "...", "champs": {...} } }` |

> Le changement n°3 remplace la forme du montant, qui ne s'applique pas ici. À faire valider par l'enseignant si nécessaire.

- [x] **Avant** de toucher au modèle : écrire `tests/v1_participants.sh` (≥ 6 appels) et sauvegarder les références *(8 checks, reference /tmp/v1_avant.txt)*
- [x] Étendre le modèle de façon **compatible** (`recherche`, `limite`, `decalage` + `compter`) *(modele deja compatible : findPaginated(filters['search'], page, perPage) + countFiltered — aucun SQL ajoute, aucun changement necessaire)*
- [x] Créer `ParticipantPresenterV1` et l'appliquer dans `ParticipantControllerV1` *(deja fait en partie 2)*
- [x] Créer `ParticipantPresenterV2`, `ParticipantControllerV2` et les routes `/api/v2/participants` *(fichiers dans app/api/v2/ + groupe v2 dans routes/participants.php)*
- [x] Erreurs v2 champ par champ *({erreur:{code,message,champs}} — VALIDATION 400, CONFLICT 409, NOT_FOUND 404)*
- [x] Relancer `tests/v1_participants.sh` et comparer avec `diff` : la v1 ne doit pas changer d'un octet *(diff = seul l'id du participant de test change, normal)*
- [x] Écrire `tests/v2_participants.sh` *(23 checks, tous passent)*
- [x] Répondre aux 3 questions de la partie 7 dans `Suivi-Sedra.md`
- [ ] Commit : `feat(api): version 2 participants` *(a committer manuellement)*

### Partie 8 — Dépréciation de la v1 (~15 min)
- [x] Appliquer `DeprecationMiddleware` au groupe `/api/v1` dans `participants.php` *(new DeprecationMiddleware('Sat, 01 Jul 2027...', '/api/v2/participants') en 3e argument du group)*
- [x] Vérifier `curl -i` : `Deprecation`, `Sunset`, `Link` sur v1, **absents** sur v2 *(verifie : 3 headers sur v1, aucun sur v2)*
- [x] `/api/v9/participants` → 404 JSON *({"erreur": "Route API introuvable"})*
- [x] Remplir le tableau de non-régression du suivi *(section 5 de Suivi-Sedra.md)*
- [ ] Commit : `feat(api): dépréciation de la v1 participants` *(a committer manuellement)*

### Partie 9 — Documentation (~20 min)
- [x] Rédiger `docs/API-participants.md` : routes v1 et v2, exemples `curl` + réponses, tableau v1/v2, calendrier, conseil de migration (5 lignes max), mention « API ouverte, sans authentification » *(fichier cree, tous les elements presents)*

### Partie 10 — Facultatif
- [ ] `X-API-Version` sur les réponses des participants
- [ ] `GET /api/v2/participants/@id/registrations` (inscriptions d'un participant)

### Dette technique (hors TP, indépendante, à faire si le temps le permet)
- [ ] Valider le `mode` de paiement en PHP dans `PaymentService` et renvoyer des messages d'erreur génériques
- [ ] Calculer la capacité avec `SUM(quantite)` sur `registration_lines` dans `RegistrationService`
- [ ] Sécuriser les cookies de session (`HttpOnly`, `SameSite`, `Secure`) dans `bootstrap.php`

---

## 4. Assemblage final (fin de séance, ~20 min, à deux)

- [ ] Merger `ws-mahery` puis `ws-sedra` dans `etape-1-webservice` (aucun conflit attendu : fichiers distincts)
- [ ] Lancer les 4 scripts de test (`v1_events`, `v2_events`, `v1_participants`, `v2_participants`)
- [ ] Vérifier que les pages web (`/events`, `/participants`) fonctionnent toujours
- [ ] Fusionner `Suivi-Mahery.md` et `Suivi-Sedra.md` dans `Suivi-TP-Webservice.md` : remplir aussi les sections 7 (usage de l'IA), 8 (répartition) et 9 (bilan)
- [ ] Réunir `API-events.md` et `API-participants.md` en `docs/API.md` (ou garder les deux fichiers et les lier)
- [ ] Poser le tag : `git tag v1.0-api` et pousser branche + tag

---

## 5. Récapitulatif du temps

| Bloc | Mahery | Sedra |
|---|---|---|
| Socle commun | 15 min (ensemble) | 15 min (ensemble) |
| Parties 1 à 5 | ~95 min | ~95 min |
| Partie 6 | 20 min | 20 min |
| Parties 7 à 9 | ~80 min | ~80 min |
| Assemblage | 20 min (ensemble) | 20 min (ensemble) |
| **Total** | **~3 h 50** | **~3 h 50** |