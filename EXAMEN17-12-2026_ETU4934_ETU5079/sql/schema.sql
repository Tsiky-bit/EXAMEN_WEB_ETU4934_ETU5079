CREATE TABLE IF NOT EXISTS tracteurs (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    immatriculation TEXT NOT NULL UNIQUE,
    marque TEXT NOT NULL,
    modele TEXT NOT NULL,
    recette_minimum REAL NOT NULL DEFAULT 0.0
);

CREATE TABLE IF NOT EXISTS chauffeurs (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL,
    prenom TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS parcelles (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL,
    hectares REAL NOT NULL
);

CREATE TABLE IF NOT EXISTS interventions (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    tracteur_id INTEGER NOT NULL,
    chauffeur_id INTEGER NOT NULL,
    parcelle_id INTEGER NOT NULL,
    date_debut TEXT NOT NULL,
    heure_debut TEXT NOT NULL,
    date_fin TEXT NOT NULL,
    heure_fin TEXT NOT NULL,
    recette REAL NOT NULL DEFAULT 0.0,
    gasoil REAL NOT NULL DEFAULT 0.0,
    FOREIGN KEY (tracteur_id) REFERENCES tracteurs(id),
    FOREIGN KEY (chauffeur_id) REFERENCES chauffeurs(id),
    FOREIGN KEY (parcelle_id) REFERENCES parcelles(id)
);

CREATE TABLE IF NOT EXISTS pannes (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    tracteur_id INTEGER NOT NULL,
    date_debut TEXT NOT NULL,
    date_fin TEXT,
    motif TEXT,
    FOREIGN KEY (tracteur_id) REFERENCES tracteurs(id)
);

CREATE TABLE IF NOT EXISTS parametres_salaire (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    pourcentage_bonus REAL NOT NULL DEFAULT 20.0,
    pourcentage_normal REAL NOT NULL DEFAULT 6.0,
    date_effet TEXT NOT NULL DEFAULT (date('now'))
);

INSERT INTO tracteurs (immatriculation, marque, modele, recette_minimum) VALUES
('TR-001', 'John Deere', '6130R', 500.0),
('TR-002', 'Case IH', 'Puma 150', 600.0),
('TR-003', 'New Holland', 'T7.270', 550.0);

INSERT INTO chauffeurs (nom, prenom) VALUES
('Rakoto', 'Jean'),
('Rabe', 'Mbola'),
('Razafy', 'Tahiry');

INSERT INTO parcelles (nom, hectares) VALUES
('Antanety', 5.0),
('Vinaninkarena', 8.0),
('Betafo', 6.5),
('Andranomanelatra', 7.0);

INSERT INTO interventions (tracteur_id, chauffeur_id, parcelle_id, date_debut, heure_debut, date_fin, heure_fin, recette, gasoil) VALUES
(1, 1, 1, '2026-11-01', '08:00', '2026-11-01', '12:00', 550.0, 80.0),
(1, 1, 2, '2026-11-01', '13:00', '2026-11-01', '17:00', 400.0, 60.0),
(2, 2, 3, '2026-11-01', '08:00', '2026-11-01', '12:00', 700.0, 90.0),
(2, 2, 4, '2026-11-01', '13:00', '2026-11-01', '17:00', 580.0, 70.0),
(3, 3, 1, '2026-11-02', '08:00', '2026-11-02', '12:00', 450.0, 50.0),
(3, 3, 2, '2026-11-02', '13:00', '2026-11-02', '17:00', 620.0, 75.0),
(1, 1, 3, '2026-11-02', '08:00', '2026-11-02', '12:00', 480.0, 65.0),
(1, 1, 4, '2026-11-02', '13:00', '2026-11-02', '17:00', 520.0, 70.0),
(2, 2, 1, '2026-11-03', '08:00', '2026-11-03', '12:00', 650.0, 85.0),
(2, 2, 2, '2026-11-03', '13:00', '2026-11-03', '17:00', 720.0, 95.0),
(3, 3, 3, '2026-11-03', '08:00', '2026-11-03', '12:00', 400.0, 55.0),
(3, 3, 4, '2026-11-03', '13:00', '2026-11-03', '17:00', 480.0, 60.0);

INSERT INTO pannes (tracteur_id, date_debut, date_fin, motif) VALUES
(2, '2026-11-02', '2026-11-02', 'Panne de carburateur'),
(3, '2026-11-04', NULL, 'Problème hydraulique');

INSERT INTO parametres_salaire (pourcentage_bonus, pourcentage_normal, date_effet) VALUES
(20.0, 6.0, '2026-01-01');