CREATE DATABASE kari;

use kari;

CREATE TABLE client (
    id_client INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    telephone VARCHAR(10) NOT NULL UNIQUE,
    email VARCHAR(150)
); 

CREATE TABLE vehicule (
    id_vehicule INT AUTO_INCREMENT PRIMARY KEY,
    marque VARCHAR(50) NOT NULL,
    modele VARCHAR(50) NOT NULL,
    immatriculation VARCHAR(20) NOT NULL UNIQUE,
    prix_jour INT NOT NULL,

    CHECK (prix_jour BETWEEN 20000 AND 80000)
);

CREATE TABLE reservation (
    id_reservation INT AUTO_INCREMENT PRIMARY KEY,

    id_client INT NOT NULL,
    id_vehicule INT NOT NULL,

    date_debut DATE NOT NULL,
    date_fin DATE NOT NULL,

    prix_jour INT NOT NULL,
    caution INT NOT NULL DEFAULT 0,

    statut VARCHAR(20) NOT NULL DEFAULT 'en_attente',

    UNIQUE (id_client, date_debut),

    CHECK (date_fin > date_debut),
    CHECK (prix_jour BETWEEN 20000 AND 80000),
    CHECK (caution BETWEEN 0 AND 500000),

    CHECK (
        statut IN (
            'en_attente',
            'confirmee',
            'en_cours',
            'terminee',
            'annulee'
        )
    ),

    FOREIGN KEY (id_client)
        REFERENCES client(id_client)
        ON DELETE CASCADE,

    FOREIGN KEY (id_vehicule)
        REFERENCES vehicule(id_vehicule)
        ON DELETE CASCADE
FOREIGN KEY (id_client)
REFERENCES client(id_client)

UNIQUE (id_client, date_debut)

CHECK (date_fin > date_debut)
);


CREATE TABLE paiement (
    id_paiement INT AUTO_INCREMENT PRIMARY KEY,
    id_reservation INT NOT NULL,
    montant INT NOT NULL,
    date_paiement DATE NOT NULL,

    CHECK (montant > 0),

    FOREIGN KEY (id_reservation)
        REFERENCES reservation(id_reservation)
        ON DELETE CASCADE
);

CREATE TABLE entretien (
    id_entretien INT AUTO_INCREMENT PRIMARY KEY,
    id_vehicule INT NOT NULL,
    date_entretien DATE NOT NULL,
    description TEXT NOT NULL,

    FOREIGN KEY (id_vehicule)
        REFERENCES vehicule(id_vehicule)
        ON DELETE CASCADE
);
