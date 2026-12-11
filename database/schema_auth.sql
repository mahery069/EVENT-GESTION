-- Tables des comptes : users, participants, audit_logs
-- Execute avant schema_events.sql 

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




-- echecs de connexion limitation des tentatives
CREATE TABLE IF NOT EXISTS login_attempts (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    email TEXT NOT NULL COLLATE NOCASE,
    ip_address TEXT NOT NULL,
    date_creation TEXT NOT NULL DEFAULT (datetime('now'))
);

-- Jetons de reinitialisation du mot de passe 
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

CREATE TABLE IF NOT EXISTS user_preferences (
    user_id INTEGER PRIMARY KEY REFERENCES users(id) ON DELETE CASCADE,
    langue TEXT NOT NULL DEFAULT 'fr' CHECK (langue IN ('fr','en')),
    notifications INTEGER NOT NULL DEFAULT 1 CHECK (notifications IN (0,1))
);