# Règles de validation par formulaire

> Document généré pour le niveau 2 - Étape 4 : Formulaires complets

---

## 1. Inscription (`/register` POST)

| Champ | Règle | Message d'erreur |
|-------|-------|------------------|
| `nom` | Requis, 2-100 caractères, lettres/espaces/tirets/apostrophes | "Le nom doit contenir entre 2 et 100 caractères" |
| `email` | Requis, format email valide, unique en base (insensible à la casse) | "L'adresse email est invalide" / "Cet email est déjà utilisé" |
| `mot_de_passe` | Requis, min 8 caractères, au moins 1 majuscule, 1 minuscule, 1 chiffre | "Le mot de passe doit contenir au moins 8 caractères, une majuscule, une minuscule et un chiffre" |
| `confirmation` | Requis, identique à `mot_de_passe` | "Les mots de passe ne correspondent pas" |
| CSRF | Jeton valide en session | "Erreur de sécurité : jeton invalide" |

**Fichiers** : `app/services/AuthService.php::register()`, `app/views/auth/register.php`

---

## 2. Connexion (`/login` POST)

| Champ | Règle | Message d'erreur |
|-------|-------|------------------|
| `email` | Requis, format email | "L'adresse email est invalide" |
| `mot_de_passe` | Requis | "Le mot de passe est requis" |
| Compte | Existe, `actif = 1`, mot de passe correct (bcrypt) | "Identifiants invalides" / "Compte désactivé" |
| Limite tentatives | Max 5 échecs / 15 min par email+IP | "Trop de tentatives, réessayez dans 15 minutes" |
| CSRF | Jeton valide | "Erreur de sécurité : jeton invalide" |

**Fichiers** : `app/services/AuthService.php::login()`, `app/views/auth/login.php`

---

## 3. Mot de passe oublié (`/forgot-password` POST)

| Champ | Règle | Message d'erreur |
|-------|-------|------------------|
| `email` | Requis, format email, compte existe et actif | "Si cet email existe, un lien de réinitialisation sera envoyé" (message générique pour sécurité) |
| CSRF | Jeton valide | "Erreur de sécurité : jeton invalide" |

**Fichiers** : `app/services/AuthService.php::forgot()`, `app/views/auth/forgot.php`

---

## 4. Réinitialisation (`/reset-password/@token` POST)

| Champ | Règle | Message d'erreur |
|-------|-------|------------------|
| `mot_de_passe` | Requis, min 8 caractères, 1 maj, 1 min, 1 chiffre | "Le mot de passe doit contenir au moins 8 caractères, une majuscule, une minuscule et un chiffre" |
| `confirmation` | Requis, identique à `mot_de_passe` | "Les mots de passe ne correspondent pas" |
| `token` (URL) | Existe en base, non expiré (24h), non utilisé | "Jeton invalide ou expiré" |
| CSRF | Jeton valide | "Erreur de sécurité : jeton invalide" |

**Fichiers** : `app/services/AuthService.php::reset()`, `app/views/auth/reset.php`

---

## 5. Profil - Infos (`/profile` POST)

| Champ | Règle | Message d'erreur |
|-------|-------|------------------|
| `nom` | Requis, 2-100 caractères | "Le nom doit contenir entre 2 et 100 caractères" |
| `email` | Requis, format email, unique (sauf si inchangé) | "L'adresse email est invalide" / "Cet email est déjà utilisé" |
| CSRF | Jeton valide | "Erreur de sécurité : jeton invalide" |
| **Rôle** | **Jamais accepté** (ignoré si présent) | — |

**Fichiers** : `app/controllers/ProfileController.php::updateProfile()`, `app/views/profile.php`

---

## 6. Profil - Mot de passe (`/profile/password` POST)

| Champ | Règle | Message d'erreur |
|-------|-------|------------------|
| `ancien_mot_de_passe` | Requis, correspond au hash en base | "L'ancien mot de passe est incorrect" |
| `mot_de_passe` | Requis, min 8 caractères, 1 maj, 1 min, 1 chiffre | "Le mot de passe doit contenir au moins 8 caractères, une majuscule, une minuscule et un chiffre" |
| `confirmation` | Requis, identique à `mot_de_passe` | "Les mots de passe ne correspondent pas" |
| CSRF | Jeton valide | "Erreur de sécurité : jeton invalide" |

**Fichiers** : `app/controllers/ProfileController.php::changePassword()`, `app/views/profile.php`

---

## 7. Création/Modification événement (`/events` POST, `/events/@id` POST)

| Champ | Règle | Message d'erreur |
|-------|-------|------------------|
| `titre` | Requis, 3-200 caractères | "Le titre doit contenir entre 3 et 200 caractères" |
| `description` | Optionnel, max 5000 caractères | "La description ne doit pas dépasser 5000 caractères" |
| `date_debut` | Requis, format `YYYY-MM-DD HH:MM`, future (> now) | "La date doit être dans le futur" |
| `lieu` | Optionnel, max 200 caractères | "Le lieu ne doit pas dépasser 200 caractères" |
| `capacite` | Requis, entier > 0 | "La capacité doit être un nombre positif" |
| `prix` | Requis, nombre >= 0 | "Le prix doit être positif ou nul" |
| `statut` | Requis, ∈ {brouillon, publie, annule} | "Statut invalide" |
| `category_id` | Requis, existe en base | "Catégorie invalide" |
| CSRF | Jeton valide | "Erreur de sécurité : jeton invalide" |

**Fichiers** : `app/helpers/EventValidator.php`, `app/controllers/EventController.php::store()/update()`, `app/views/events/form.php`

---

## 8. Inscription à un événement (`/events/@id/register` POST)

| Champ | Règle | Message d'erreur |
|-------|-------|------------------|
| `type_billet` | Requis, ∈ {standard, vip, etudiant, ...} (libre) | — |
| `quantite` | Requis, entier ≥ 1, ≤ places restantes | "Quantité invalide" / "Pas assez de places" |
| Participant | Profil participant existe, non supprimé | "Profil participant introuvable" |
| Événement | Existe, `statut = publie`, non supprimé, places dispo | "Événement non trouvé" / "Événement complet" |
| Double inscription | UNIQUE (participant_id, event_id) + check service | "Vous êtes déjà inscrit à cet événement" |
| CSRF | Jeton valide | "Erreur de sécurité : jeton invalide" |

**Fichiers** : `app/services/RegistrationService.php::registerToEvent()`, `app/controllers/RegistrationController.php::store()`, `app/views/events/show.php`

---

## 9. Paiement (`/registrations/@id/payments` POST)

| Champ | Règle | Message d'erreur |
|-------|-------|------------------|
| `montant` | Requis, nombre > 0, ≤ solde restant | "Le montant doit être positif" / "Le montant dépasse le solde restant" |
| `mode` | Requis, ∈ {especes, mobile_money, carte} | "Mode de paiement invalide" |
| Inscription | Appartient au participant (ou rôle orga/respo/admin) | "Accès non autorisé" |
| Solde | > 0 | "Cette inscription est déjà entièrement payée" |
| CSRF | Jeton valide | "Erreur de sécurité : jeton invalide" |

**Fichiers** : `app/services/PaymentService.php::recordPayment()`, `app/controllers/PaymentController.php::store()`, `app/views/payments/form.php`

---

## 10. Catégories admin (`/admin/categories` POST)

| Champ | Règle | Message d'erreur |
|-------|-------|------------------|
| `nom` | Requis, 2-100 caractères, unique | "Le nom doit contenir entre 2 et 100 caractères" / "Cette catégorie existe déjà" |
| CSRF | Jeton valide | "Erreur de sécurité : jeton invalide" |

**Fichiers** : `app/controllers/CategoryController.php::store()/update()`, `app/views/admin/categories.php`

---

## 11. Comptes admin (`/admin/users/@id/role` POST)

| Champ | Règle | Message d'erreur |
|-------|-------|------------------|
| `role` | Requis, ∈ {participant, organisateur, responsable, administrateur} | "Rôle invalide" |
| Cible | ≠ utilisateur courant (auto-protection) | "Vous ne pouvez pas modifier votre propre rôle" |
| CSRF | Jeton valide | "Erreur de sécurité : jeton invalide" |

**Fichiers** : `app/controllers/AdminController.php::updateUserRole()`, `app/views/admin/users.php`

---

## Protection globale

- **CSRF** : Tous formulaires POST → `Csrf::field()` + `Csrf::verifyCsrf()` dans contrôleurs
- **Double envoi** : Pattern POST-Redirect-GET (redirection après succès)
- **Saisie conservée** : `value="<?= e($data['champ'] ?? '') ?>"` dans les vues
- **Erreurs près champs** : `<small class="form-error" role="alert">` avec `aria-describedby` + `aria-invalid="true"`
- **Validation serveur** : Systématique, jamais seulement côté client