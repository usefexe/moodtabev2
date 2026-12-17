CREATE DATABASE IF NOT EXISTS kitabi;
USE kitabi;


CREATE TABLE auteurs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    pays VARCHAR(100) NOT NULL
);

CREATE TABLE livres (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(150) NOT NULL,
    categorie VARCHAR(50) NOT NULL,
    pages INT NOT NULL,
    auteur_id INT NOT NULL,
    date_ajout DATE DEFAULT (CURRENT_DATE),
    disponible BOOLEAN DEFAULT TRUE,

    CONSTRAINT fk_livres_auteurs
        FOREIGN KEY (auteur_id)
        REFERENCES auteurs(id)
        ON DELETE CASCADE,

    CONSTRAINT chk_pages
        CHECK (pages > 0),

    CONSTRAINT chk_categorie
        CHECK (categorie IN ('roman', 'bd', 'poesie', 'essai'))
);
