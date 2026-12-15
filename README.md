# EventManager

> Plateforme web de gestion et d'organisation d'événements (conférences, formations, concerts, mariages, séminaires...)
> Développé avec **Flight PHP** (micro-framework) + **SQLite** + **CSS Glassmorphism**

---

## 📋 Fonctionnalités

### 👥 Comptes & Authentification
- Inscription / Connexion / Déconnexion
- Mot de passe haché (bcrypt via `password_hash`)
- Limitation des tentatives de connexion
- Mot de passe oublié / réinitialisation par email (jeton sécurisé, usage unique, 1 h)
- Limite des demandes de réinitialisation (3/h par e-mail, 10/h par IP)
- Vérification de l'adresse e-mail (lien 24 h, renvoi, usage unique)
- Changement d'adresse e-mail avec double vérification (ancienne adresse active jusqu'au clic)
- Inscription et paiement bloqués tant que l'e-mail n'est pas vérifié
- Préférences utilisateur : langue FR/EN et notifications (`/profile`)
- Détection de perte de connexion : bandeau, saisie conservée, anti-doublon
- 5 rôles : **Visiteur**, **Participant**, **Organisateur**, **Responsable**, **Administrateur**
- Protection des routes par middleware (Auth + Role)

### 🎫 Événements
- Liste paginée avec **recherche**, **tri** (date, titre, prix), **filtres** (catégorie, statut, période)
- Détail d'un événement (places restantes, organisateur, catégorie)
- CRUD complet pour Organisateurs/Responsables/Admins
- Suppression logique (`deleted_at`) + corbeille (restauration / suppression définitive admin)

### 📝 Inscriptions & Paiements
- Inscription à un événement (choix type billet, quantité, contrôle capacité)
- Lignes d'inscription (prix unitaire copié, total auto)
- Statuts : `en_attente` → `confirmee` / `annulee`
- Paiements multiples par inscription (espèces, mobile money, carte)
- Solde restant calculé automatiquement
- Mes inscriptions (participant) / Toutes inscriptions (organisateur+)

### 📊 Tableau de bord (Responsable + Admin)
- Indicateurs : événements à venir, inscriptions, taux remplissage, montants encaissés/en attente
- Filtre par période (date début/fin)
- **Graphique Chart.js** : inscriptions par période (jour/semaine/mois/année) ou par catégorie

### ⚙️ Administration (Admin)
- Gestion comptes : changement rôle, activation/désactivation
- Gestion catégories : CRUD complet
- Journal des actions sensibles (`/admin/journal`) : pagination + filtres action/utilisateur/date

### 👤 Profil utilisateur
- Modification nom / email
- Changement mot de passe (ancien requis)
- Aucun champ "rôle" modifiable

---

## 🛠 Stack technique

| Composant | Version |
|-----------|---------|
| PHP | ≥ 8.1 (testé 8.3) |
| Flight PHP | 3.x (micro-framework) |
| SQLite | 3.x (extension `pdo_sqlite`) |
| Composer | 2.x |
| Chart.js | 4.4 (CDN) |
| CSS | Vanilla (CSS Variables, Glassmorphism, responsive) |

---

## 🚀 Installation & Lancement

### 1. Cloner le dépôt
```bash
git clone https://github.com/mahery069/EVENT-GESTION.git
cd EVENT-GESTION
```

### 2. Installer les dépendances
```bash
composer install
```

### 3. Créer la base de données
```bash
# Option A : Script PHP (recommandé - gère l'ordre et FK)
php database/init.php --reset

# Option B : SQL direct
sqlite3 app/database.sqlite < schema.sql
sqlite3 app/database.sqlite < seed.sql
```

### 4. Lancer le serveur de développement
```bash
php -S localhost:8000 -t public
```

### 5. Ouvrir dans le navigateur
```
http://localhost:8000
```

---

## 🔐 Comptes de démonstration

| Rôle | Email | Mot de passe |
|------|-------|--------------|
| **Participant** | nyavosedraniaina@gmail.com | `Demo1234!` |
| **Participant 2** | avoniaina3@gmail.com | `Demo1234!` |
| **Organisateur** | maheryharison20@gmail.com | `Demo1234!` |
| **Responsable** | responsable@demo.mg | `Demo1234!` |
| **Administrateur** | admin@demo.mg | `Demo1234!` |

> Tous les mots de passe sont hashés avec bcrypt (coût 10). La chaîne `Demo1234!` est le clair.
> Les adresses e-mail des comptes de démonstration sont **pré-vérifiées** (`email_verified_at` renseigné dans `seed.sql`).

---

## 📧 Envoi des e-mails (simulé)

L'application n'envoie **pas de vrais e-mails** en environnement de développement :

- `AuthService::sendMail()` écrit chaque message dans **`app/log/mails.log`** (date, destinataire, sujet, corps) puis tente `mail()`.
- Les liens contenus dans les e-mails utilisent `app.url` (`http://localhost:8000`, défini dans `app/config/bootstrap.php`).
- Pour la vérification e-mail et le mot de passe oublié, ouvrez `app/log/mails.log` et copiez le lien `http://localhost:8000/verify-email/...` ou `/reset-password/...` dans le navigateur.
- En production, configurez un vrai transport (SMTP) à la place de `mail()`.

---

## 🌐 Préférences et robustesse

- **Langue** : chaque utilisateur choisit `fr` ou `en` dans `/profile` → « Préférences ». La préférence est stockée en base (`user_preferences`) : elle est retrouvée après déconnexion puis connexion depuis un autre navigateur. Les libellés traduits couvrent la navigation et le profil (`app/lang/fr.php`, `app/lang/en.php`).
- **Notifications** : case à cocher activant/désactivant les notifications (persistée en base).
- **Perte de connexion** : un bandeau apparaît si le réseau tombe (`navigator.onLine`), avec un bouton « Réessayer ». Les formulaires POST conservent leur saisie dans `sessionStorage` (les mots de passe exclus) et les boutons submit sont désactivés pendant l'envoi pour éviter les doublons. L'unicité métier reste vérifiée côté serveur.

## ⚠️ Fonctions non terminées / limites connues

- Traduction partielle : seuls la navigation, le profil et quelques libellés sont traduits ; le reste des vues reste en français.
- Les notifications sont enregistrées en base mais aucun canal d'envoi réel n'est branché.
- Pas de tests automatisés (PHPUnit) : les vérifications sont manuelles.
- `app/database.sqlite` est créé localement à l'initialisation et n'est pas versionné.

---

## 📁 Structure du projet

```
EVENT-GESTION/
├── public/                 # Point d'entrée web (index.php, css, js)
│   ├── index.php           # Front controller
│   └── css/style.css       # Design system (glassmorphism, responsive)
├── app/
│   ├── controllers/        # Contrôleurs (Home, Auth, Event, Registration, Payment, Dashboard, Admin, Profile, Participant, Trash, Category)
│   ├── repositories/       # Accès données (Event, Registration, Payment, Stats, Category, Participant, User)
│   ├── services/           # Métier (RegistrationService, PaymentService, AuthService, PolicyService)
│   ├── middlewares/        # AuthMiddleware, RoleMiddleware
│   ├── helpers/            # Flash, Csrf, PageRenderer, Navigation, Validator
│   ├── views/              # Vues PHP (layouts, events, registrations, payments, dashboard, admin, auth, profile, participants, trash, components)
│   └── config/             # routes.php, routes_events.php, services.php
├── database/
│   ├── init.php            # Script d'initialisation BDD (ordre + FK)
│   ├── schema_auth.sql     # Tables comptes
│   ├── schema_events.sql   # Tables événements
│   ├── seed_auth.sql       # Données démo comptes
│   └── seed_events.sql     # Données démo événements
├── schema.sql              # ✅ Schéma unifié (racine)
├── seed.sql                # ✅ Seed unifié (racine)
├── composer.json
└── README.md
```

---

## 🗂 Routes principales

| Méthode | URL | Rôle requis | Description |
|---------|-----|-------------|-------------|
| GET | `/` | Visiteur | Accueil |
| GET/POST | `/register` | Visiteur | Inscription |
| GET/POST | `/login` | Visiteur | Connexion |
| POST | `/logout` | Connecté | Déconnexion |
| GET/POST | `/forgot-password` | Visiteur | Mot de passe oublié |
| GET/POST | `/reset-password/@token` | Visiteur | Réinitialisation |
| GET | `/verify-email/@token` | Visiteur | Confirmation d'adresse e-mail |
| POST | `/profile/resend-verification` | Connecté | Renvoi du lien de vérification |
| GET | `/events` | Visiteur | Liste événements (recherche, tri, filtres) |
| GET | `/events/@id` | Visiteur | Détail événement |
| POST | `/events/@id/register` | Participant | S'inscrire |
| POST | `/events/@id/cancel` | Participant | Annuler inscription |
| GET | `/my-registrations` | Participant | Mes inscriptions |
| GET | `/registrations` | Organisateur+ | Toutes inscriptions (admin) |
| GET/POST | `/registrations/@id/payments` | Participant/Orga | Paiements d'une inscription |
| GET | `/dashboard` | Responsable+ | Tableau de bord + graphique |
| GET/POST | `/profile` | Connecté | Profil (nom, email) |
| POST | `/profile/password` | Connecté | Changement MDP |
| GET/POST | `/admin/users` | Admin | Gestion comptes |
| GET/POST | `/admin/categories` | Admin | Gestion catégories |
| GET | `/admin/journal` | Admin | Journal des actions sensibles |
| POST | `/profile/preferences` | Connecté | Langue + notifications |
| GET | `/trash` | Organisateur+ | Corbeille (restaurer/purger) |

---

## 🎨 Design System

- **Couleurs** : Rose principal (`#C2185B`), Bleu secondaire (`#1D5FD1`), Sombre (`#1E1B2E`)
- **Glassmorphism** : `backdrop-filter: blur(10px)`, fonds semi-transparents
- **Responsive** : Mobile-first, breakpoint 768px (hamburger menu)
- **Accessibilité** : Focus visible, skip link, ARIA labels, contraste vérifié
- **Composants** : 3 niveaux boutons (primary/secondary/outline), badges, cartes, tableaux, formulaires

---

## 🧪 Tests manuels (scénario démo)

1. **Visiteur** : aller sur `/events`, filtrer par catégorie "Formation", trier par date
2. **Participant** : se connecter (`nyavosedraniaina@gmail.com` / `Demo1234!`), s'inscrire à "Formation Flight PHP" (quantité 1)
3. **Participant** : aller sur `/my-registrations`, voir l'inscription, payer le solde
4. **Organisateur** : se connecter (`maheryharison20@gmail.com`), créer un événement, le publier
5. **Admin** : se connecter (`admin@demo.mg`), aller sur `/admin/users`, changer un rôle, désactiver un compte
6. **Responsable** : se connecter (`responsable@demo.mg`), aller sur `/dashboard`, changer la période, basculer graphique par catégorie

---

## 📝 Scripts utiles

```bash
# Recréer la BDD propre (schema + seed)
php database/init.php --reset

# Vider la BDD (garde le fichier)
sqlite3 database.sqlite "DELETE FROM payments; DELETE FROM registration_lines; DELETE FROM registrations; DELETE FROM events; DELETE FROM categories; DELETE FROM participants; DELETE FROM users; DELETE FROM audit_logs; DELETE FROM login_attempts; DELETE FROM password_resets; DELETE FROM notifications;"

# Voir la structure
sqlite3 database.sqlite ".schema"

# Lancer les tests (si configurés)
composer test
```

---

## 📄 Licence

Projet étudiant — Flight PHP niveau 1 & 2 — Binôme ETU 4141 (Sedra276) & ETU 4546 (mahery069)

---

## 🔗 Liens

- **Dépôt Git** : https://github.com/mahery069/EVENT-GESTION.git
- **Flight PHP** : https://flightphp.com/
- **Chart.js** : https://www.chartjs.org/