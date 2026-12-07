INSERT INTO categories (nom) VALUES ('Conférence'), ('Formation'), ('Concert'), ('Mariage'), ('Séminaire');

INSERT INTO events (titre, description, date_debut, lieu, capacite, prix, statut, category_id, organizer_id) VALUES
('Conférence sur le numérique', 'Introduction au numérique pour les petites structures', '2027-01-20 09:00', 'Antananarivo', 100, 20000, 'publie', 1, 3),
('Formation Flight PHP', 'Atelier pratique de deux jours', '2027-02-05 08:30', 'Antananarivo', 30, 50000, 'publie', 2, 3),
('Concert de fin d''année', 'Soirée musicale', '2027-02-27 18:00', 'Antsirabe', 200, 15000, 'publie', 3, 3),
('Séminaire de gestion', 'Gestion de projet en équipe', '2027-03-12 09:00', 'Toamasina', 50, 30000, 'brouillon', 5, 3);

INSERT INTO registrations (participant_id, event_id, statut, total) VALUES
(1, 1, 'confirmee', 40000), (2, 1, 'en_attente', 20000), (1, 2, 'confirmee', 50000);

INSERT INTO registration_lines (registration_id, type_billet, quantite, prix_unitaire) VALUES
(1, 'Standard', 2, 20000), (2, 'Standard', 1, 20000), (3, 'Standard', 1, 50000);

INSERT INTO payments (registration_id, montant, mode) VALUES
(1, 40000, 'mobile_money'), (3, 50000, 'especes');
