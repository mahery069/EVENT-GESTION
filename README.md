# EventManager

> Plateforme web de gestion et d'organisation d'événements (conférences, formations, concerts, mariages, séminaires...)
> Développé avec **Flight PHP** (micro-framework) + **SQLite** + **CSS Glassmorphism**

---

## 📋 Fonctionnalités

### 👥 Comptes & Authentification
- Inscription / Connexion / Déconnexion
- Mot de passe haché (bcrypt via `password_hash`)
- Limitation des tentatives de connexion
- Mot de passe oublié / réinitialisation par email (jeton sécurisé)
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
sqlite3 database.sqlite < schema.sql
sqlite3 database.sqlite < seed.sql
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
| **Participant** | participant@demo.mg | `Demo1234!` |
| **Participant 2** | participant2@demo.mg | `Demo1234!` |
| **Organisateur** | organisateur@demo.mg | `Demo1234!` |
| **Responsable** | responsable@demo.mg | `Demo1234!` |
| **Administrateur** | admin@demo.mg | `Demo1234!` |

> Tous les mots de passe sont hashés avec bcrypt (coût 10). La chaîne `Demo1234!` est le clair.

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
2. **Participant** : se connecter (`participant@demo.mg` / `Demo1234!`), s'inscrire à "Formation Flight PHP" (quantité 1)
3. **Participant** : aller sur `/my-registrations`, voir l'inscription, payer le solde
4. **Organisateur** : se connecter (`organisateur@demo.mg`), créer un événement, le publier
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