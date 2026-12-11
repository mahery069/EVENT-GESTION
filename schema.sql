-- ============================================
-- EventManager - Schéma complet de la base SQLite
-- Généré automatiquement depuis database/schema_auth.sql + database/schema_events.sql
-- ============================================

-- Activer les clés étrangères (requis à chaque connexion SQLite)
PRAGMA foreign_keys = ON;

-- ============================================
-- 1. TABLES COMPTES (authentification, participants, audit)
-- ============================================

CREATE TABLE IF NOT EXISTS users (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL,
    email TEXT NOT NULL UNIQUE COLLATE NOCASE,
    mot_de_passe TEXT NOT NULL,
    role TEXT NOT NULL DEFAULT 'participant'
        CHECK (role IN ('participant','organisateur','responsable','administrateur')),
    actif INTEGER NOT NULL DEFAULT 1 CHECK (actif IN (0,1)),
    email_verified_at TEXT,
    date_creation TEXT NOT NULL DEFAULT (datetime('now'))
);

CREATE TABLE IF NOT EXISTS participants (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER UNIQUE REFERENCES users(id) ON DELETE SET NULL,
    nom TEXT NOT NULL,
    email TEXT NOT NULL UNIQUE COLLATE NOCASE,
    telephone TEXT,
    deleted_at TEXT,
    date_creation TEXT NOT NULL DEFAULT (datetime('now'))
);

CREATE TABLE IF NOT EXISTS audit_logs (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER REFERENCES users(id) ON DELETE SET NULL,
    action TEXT NOT NULL,
    entite TEXT NOT NULL,
    entite_id INTEGER,
    details TEXT,
    adresse_ip TEXT,
    date_creation TEXT NOT NULL DEFAULT (datetime('now'))
);

CREATE INDEX IF NOT EXISTS idx_participants_user ON participants(user_id);
CREATE INDEX IF NOT EXISTS idx_audit_user ON audit_logs(user_id);
CREATE INDEX IF NOT EXISTS idx_audit_date ON audit_logs(date_creation);

-- Échecs de connexion - limitation des tentatives
CREATE TABLE IF NOT EXISTS login_attempts (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    email TEXT NOT NULL COLLATE NOCASE,
    ip_address TEXT NOT NULL,
    date_creation TEXT NOT NULL DEFAULT (datetime('now'))
);

-- Jetons de réinitialisation du mot de passe
CREATE TABLE IF NOT EXISTS password_resets (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL REFERENCES users(id) ON DELETE CASCADE,
    token_hash TEXT NOT NULL UNIQUE,
    expires_at TEXT NOT NULL,
    date_creation TEXT NOT NULL DEFAULT (datetime('now'))
);

CREATE INDEX IF NOT EXISTS idx_attempts_email ON login_attempts(email, date_creation);
CREATE INDEX IF NOT EXISTS idx_attempts_ip ON login_attempts(ip_address, date_creation);
CREATE INDEX IF NOT EXISTS idx_resets_user ON password_resets(user_id);

-- Limitation des demandes de reinitialisation du mot de passe
CREATE TABLE IF NOT EXISTS password_reset_attempts (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    email TEXT NOT NULL COLLATE NOCASE,
    ip_address TEXT NOT NULL,
    date_creation TEXT NOT NULL DEFAULT (datetime('now'))
);

CREATE INDEX IF NOT EXISTS idx_reset_attempts_email ON password_reset_attempts(email, date_creation);
CREATE INDEX IF NOT EXISTS idx_reset_attempts_ip ON password_reset_attempts(ip_address, date_creation);

-- Jetons de verification d'adresse e-mail (inscription et changement d'adresse)
CREATE TABLE IF NOT EXISTS email_verification_tokens (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL REFERENCES users(id) ON DELETE CASCADE,
    token_hash TEXT NOT NULL UNIQUE,
    type TEXT NOT NULL DEFAULT 'verify' CHECK (type IN ('verify','email_change')),
    new_email TEXT,
    expires_at TEXT NOT NULL,
    date_creation TEXT NOT NULL DEFAULT (datetime('now'))
);

CREATE INDEX IF NOT EXISTS idx_email_tokens_user ON email_verification_tokens(user_id);

-- ============================================
-- 2. TABLES ÉVÉNEMENTS (events, inscriptions, paiements)
-- ============================================

CREATE TABLE IF NOT EXISTS categories (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL UNIQUE
);

CREATE TABLE IF NOT EXISTS events (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    titre TEXT NOT NULL,
    description TEXT,
    date_debut TEXT NOT NULL,
    lieu TEXT,
    capacite INTEGER NOT NULL CHECK (capacite > 0),
    prix REAL NOT NULL DEFAULT 0 CHECK (prix >= 0),
    statut TEXT NOT NULL DEFAULT 'publie' CHECK (statut IN ('brouillon','publie','annule')),
    category_id INTEGER NOT NULL REFERENCES categories(id) ON DELETE RESTRICT,
    organizer_id INTEGER NOT NULL REFERENCES users(id) ON DELETE RESTRICT,
    deleted_at TEXT
);

CREATE TABLE IF NOT EXISTS registrations (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    participant_id INTEGER NOT NULL REFERENCES participants(id) ON DELETE RESTRICT,
    event_id INTEGER NOT NULL REFERENCES events(id) ON DELETE RESTRICT,
    statut TEXT NOT NULL DEFAULT 'en_attente' CHECK (statut IN ('en_attente','confirmee','annulee')),
    total REAL NOT NULL DEFAULT 0 CHECK (total >= 0),
    date_creation TEXT NOT NULL DEFAULT (datetime('now')),
    UNIQUE (participant_id, event_id)
);

CREATE TABLE IF NOT EXISTS registration_status_history (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    registration_id INTEGER NOT NULL REFERENCES registrations(id) ON DELETE CASCADE,
    old_status TEXT NOT NULL CHECK (old_status IN ('en_attente','confirmee','annulee')),
    new_status TEXT NOT NULL CHECK (new_status IN ('en_attente','confirmee','annulee')),
    changed_by_user_id INTEGER REFERENCES users(id) ON DELETE SET NULL,
    changed_at TEXT NOT NULL DEFAULT (datetime('now')),
    reason TEXT
);

CREATE INDEX IF NOT EXISTS idx_reg_status_history_registration ON registration_status_history(registration_id);
CREATE INDEX IF NOT EXISTS idx_reg_status_history_date ON registration_status_history(changed_at);

CREATE TABLE IF NOT EXISTS registration_lines (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    registration_id INTEGER NOT NULL REFERENCES registrations(id) ON DELETE CASCADE,
    type_billet TEXT NOT NULL,
    quantite INTEGER NOT NULL CHECK (quantite > 0),
    prix_unitaire REAL NOT NULL CHECK (prix_unitaire >= 0)
);

CREATE TABLE IF NOT EXISTS payments (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    registration_id INTEGER NOT NULL REFERENCES registrations(id) ON DELETE RESTRICT,
    montant REAL NOT NULL CHECK (montant > 0),
    mode TEXT NOT NULL CHECK (mode IN ('especes','mobile_money','carte')),
    statut TEXT NOT NULL DEFAULT 'valide' CHECK (statut IN ('valide','annule')),
    date_paiement TEXT NOT NULL DEFAULT (datetime('now'))
);

CREATE TABLE IF NOT EXISTS notifications (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL REFERENCES users(id) ON DELETE CASCADE,
    event_id INTEGER REFERENCES events(id) ON DELETE CASCADE,
    message TEXT NOT NULL,
    lu INTEGER NOT NULL DEFAULT 0 CHECK (lu IN (0,1)),
    date_creation TEXT NOT NULL DEFAULT (datetime('now'))
);

CREATE INDEX IF NOT EXISTS idx_events_category ON events(category_id);
CREATE INDEX IF NOT EXISTS idx_events_date ON events(date_debut);
CREATE INDEX IF NOT EXISTS idx_registrations_event ON registrations(event_id);
CREATE INDEX IF NOT EXISTS idx_payments_registration ON payments(registration_id);