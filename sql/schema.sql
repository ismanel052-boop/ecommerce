CREATE TABLE categorie (
id INTEGER PRIMARY KEY AUTOINCREMENT,
nom TEXT NOT NULL
);
INSERT INTO categorie (nom) VALUES ('Men''s'), ('Women''s'), ('Kid''s');

CREATE TABLE produit (
    id           INTEGER PRIMARY KEY AUTOINCREMENT,
    nom          TEXT NOT NULL,
    prix         REAL,
    description  TEXT,
    note         INTEGER CHECK (note BETWEEN 1 AND 5),
    photo        TEXT,
    categorie_id INTEGER,
    FOREIGN KEY (categorie_id) REFERENCES categorie(id)
);

INSERT INTO produit (nom, prix, description, note, photo, categorie_id) VALUES
('Chemise', 29.90, 'Chemise en coton', 4,'men-01.jpg', 1),
('Polo',      24.50, 'Polo pour le sport',5, 'men-02.jpg', 1),
('Veste',    59.00, 'Veste mi-saison.',3, 'men-03.jpg', 1);