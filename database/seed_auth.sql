INSERT INTO users (nom, email, password_hash, role) VALUES
('Administrateur', 'admin@eventmanager.test', '$2y$10$0urtt/.R7oFl1oBcxiZJb.RJcr/KDgybz5IHRKzsgsvVGRIpsrx0S', 'administrateur'),
('Responsable', 'responsable@eventmanager.test', '$2y$10$0urtt/.R7oFl1oBcxiZJb.RJcr/KDgybz5IHRKzsgsvVGRIpsrx0S', 'responsable'),
('Organisateur', 'organisateur@eventmanager.test', '$2y$10$0urtt/.R7oFl1oBcxiZJb.RJcr/KDgybz5IHRKzsgsvVGRIpsrx0S', 'organisateur'),
('Participant Un', 'participant1@eventmanager.test', '$2y$10$0urtt/.R7oFl1oBcxiZJb.RJcr/KDgybz5IHRKzsgsvVGRIpsrx0S', 'participant'),
('Participant Deux', 'participant2@eventmanager.test', '$2y$10$0urtt/.R7oFl1oBcxiZJb.RJcr/KDgybz5IHRKzsgsvVGRIpsrx0S', 'participant');

INSERT INTO participants (user_id, telephone) VALUES (4, '034 00 000 01'), (5, '034 00 000 02');
