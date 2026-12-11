-- Comptes de demonstration (mot de passe de tous les comptes : Demo1234!)
-- Les ids 1 et 2 (participants) et 3 (organisateur) sont attendus par seed_events.sql

INSERT INTO users (nom, email, mot_de_passe, role, email_verified_at) VALUES
('Rakoto Jean',       'nyavosedraniaina@gmail.com', '$2y$10$uLdEm3Z64UgymhxmsECJsuDeg.SPDWlFWczrA14D/hStb75Y3Tszm', 'participant', datetime('now')),
('Rasoa Marie',       'avoniaina3@gmail.com',       '$2y$10$H.G/RuXSNGL5mzHzLtRhrejcbHpMbIaPRf9roZx505GFu6JA61MxS', 'participant', datetime('now')),
('Andry Organisateur','maheryharison20@gmail.com',  '$2y$10$gdpzZsmJpHvIYsvdQm.HpOjDSyxqp8mb1PGfYBWxCi7kqVlB5NBkK', 'organisateur', datetime('now')),
('Hery Responsable',  'responsable@demo.mg',         '$2y$10$gFwh0zT4eCfTIaiibCWezuVL3cKf/xdR8ZeAH/xerJatCWo23I1GG', 'responsable', datetime('now')),
('Admin Système',     'admin@demo.mg',               '$2y$10$ao0IVvJDRTYVXglhYBEDseeZjsNb6oBUrTSYBwbE4DFf6Gtns2qcm', 'administrateur', datetime('now'));

INSERT INTO participants (user_id, nom, email, telephone) VALUES
(1, 'Rakoto Jean', 'nyavosedraniaina@gmail.com', '034 00 000 01'),
(2, 'Rasoa Marie', 'avoniaina3@gmail.com',       '034 00 000 02');