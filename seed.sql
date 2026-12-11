-- ============================================
-- EventManager - Jeu de données de démonstration
-- Généré automatiquement depuis database/seed_auth.sql + database/seed_events.sql
-- Mot de passe de tous les comptes : Demo1234!
-- ============================================

-- Activer les clés étrangères
PRAGMA foreign_keys = ON;

-- ============================================
-- 1. COMPTES DE DÉMONSTRATION
-- ============================================

-- Les ids 1 et 2 (participants) et 3 (organisateur) sont attendus par les insertions événements
INSERT INTO users (nom, email, mot_de_passe, role, email_verified_at) VALUES
('Rakoto Jean',       'nyavosedraniaina@gmail.com', '$2y$10$uLdEm3Z64UgymhxmsECJsuDeg.SPDWlFWczrA14D/hStb75Y3Tszm', 'participant', datetime('now')),
('Rasoa Marie',       'avoniaina3@gmail.com',       '$2y$10$H.G/RuXSNGL5mzHzLtRhrejcbHpMbIaPRf9roZx505GFu6JA61MxS', 'participant', datetime('now')),
('Andry Organisateur','maheryharison20@gmail.com',  '$2y$10$gdpzZsmJpHvIYsvdQm.HpOjDSyxqp8mb1PGfYBWxCi7kqVlB5NBkK', 'organisateur', datetime('now')),
('Hery Responsable',  'responsable@demo.mg',         '$2y$10$gFwh0zT4eCfTIaiibCWezuVL3cKf/xdR8ZeAH/xerJatCWo23I1GG', 'responsable', datetime('now')),
('Admin Système',     'admin@demo.mg',               '$2y$10$ao0IVvJDRTYVXglhYBEDseeZjsNb6oBUrTSYBwbE4DFf6Gtns2qcm', 'administrateur', datetime('now'));

INSERT INTO participants (user_id, nom, email, telephone) VALUES
(1, 'Rakoto Jean', 'nyavosedraniaina@gmail.com', '034 00 000 01'),
(2, 'Rasoa Marie', 'avoniaina3@gmail.com',       '034 00 000 02');

-- ============================================
-- 2. CATÉGORIES
-- ============================================

INSERT INTO categories (nom) VALUES ('Conférence'), ('Formation'), ('Concert'), ('Mariage'), ('Séminaire');

-- ============================================
-- 3. ÉVÉNEMENTS
-- ============================================

-- organizer_id = 3 (Andry Organisateur)
INSERT INTO events (titre, description, date_debut, lieu, capacite, prix, statut, category_id, organizer_id) VALUES
('Conférence sur le numérique', 'Introduction au numérique pour les petites structures', '2027-01-20 09:00', 'Antananarivo', 100, 20000, 'publie', 1, 3),
('Formation Flight PHP', 'Atelier pratique de deux jours', '2027-02-05 08:30', 'Antananarivo', 30, 50000, 'publie', 2, 3),
('Concert de fin d''année', 'Soirée musicale', '2027-02-27 18:00', 'Antsirabe', 200, 15000, 'publie', 3, 3),
('Séminaire de gestion', 'Gestion de projet en équipe', '2027-03-12 09:00', 'Toamasina', 50, 30000, 'brouillon', 5, 3);

-- ============================================
-- 4. INSCRIPTIONS + LIGNES + PAIEMENTS
-- ============================================

-- participant_id 1 = Rakoto, participant_id 2 = Rasoa
-- event_id 1 = Conférence, event_id 2 = Formation Flight PHP
INSERT INTO registrations (participant_id, event_id, statut, total) VALUES
(1, 1, 'confirmee', 40000),
(2, 1, 'en_attente', 20000),
(1, 2, 'confirmee', 50000);

-- registration_id 1, 2, 3 correspondent aux 3 lignes ci-dessus
INSERT INTO registration_lines (registration_id, type_billet, quantite, prix_unitaire) VALUES
(1, 'Standard', 2, 20000),
(2, 'Standard', 1, 20000),
(3, 'Standard', 1, 50000);

-- Paiements : registration_id 1 (40000 mobile_money), registration_id 3 (50000 espèces)
INSERT INTO payments (registration_id, montant, mode) VALUES
(1, 40000, 'mobile_money'),
(3, 50000, 'especes');