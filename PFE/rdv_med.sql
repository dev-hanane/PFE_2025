CREATE if not exists DATABASE rdv_medical ;
USE rdv_medical;

-- Table des spécialités
CREATE TABLE specialite (
    id_specialite INT AUTO_INCREMENT PRIMARY KEY,
    nom_specialite VARCHAR(100) NOT NULL UNIQUE
);

-- Table utilisateur
CREATE TABLE utilisateur (
    id_user INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100),
    prenom VARCHAR(100),
    email VARCHAR(150) UNIQUE,
    mot_de_passe VARCHAR(255),
    role ENUM('patient', 'docteur') NOT NULL,
    telephone VARCHAR(20),
    adresse TEXT
);

-- Table patient
CREATE TABLE patient (
    id_patient INT AUTO_INCREMENT PRIMARY KEY,
    id_user INT,
    date_naissance DATE,
    sexe ENUM('Homme', 'Femme'),
    FOREIGN KEY (id_user) REFERENCES utilisateur(id_user)
);

-- Table docteur
CREATE TABLE docteur (
    id_doctor INT AUTO_INCREMENT PRIMARY KEY,
    id_user INT,
    id_specialite INT,
    tarif_consultation DECIMAL(8,2),
    presentiel BOOLEAN,
    en_ligne BOOLEAN,
    num_inscription VARCHAR(100),
    FOREIGN KEY (id_user) REFERENCES utilisateur(id_user),
    FOREIGN KEY (id_specialite) REFERENCES specialite(id_specialite)
);

-- Table disponibilités
CREATE TABLE disponibilite (
    id_disponibilite INT AUTO_INCREMENT PRIMARY KEY,
    id_doctor INT,
    date DATE,
    heure_debut TIME,
    heure_fin TIME,
    statut ENUM('disponible', 'réservé', 'indisponible') DEFAULT 'disponible',
    FOREIGN KEY (id_doctor) REFERENCES docteur(id_doctor)
);

-- Table rendez-vous
CREATE TABLE rendez_vous (
    id_rdv INT AUTO_INCREMENT PRIMARY KEY,
    id_doctor INT,
    id_patient INT,
    date_heure DATETIME,
    duree INT,
    type_consultation ENUM('présentiel', 'en_ligne'),
    statut ENUM('en_attente', 'confirmé', 'annulé', 'terminé') DEFAULT 'en_attente',
    motif TEXT,
    FOREIGN KEY (id_doctor) REFERENCES docteur(id_doctor),
    FOREIGN KEY (id_patient) REFERENCES patient(id_patient)
);

-- Table paiement
CREATE TABLE paiement (
    id_paiement INT AUTO_INCREMENT PRIMARY KEY,
    id_rdv INT,
    montant DECIMAL(8,2),
    date_paiement DATE,
    statut ENUM('payé', 'en_attente', 'remboursé') DEFAULT 'en_attente',
    methode_paiement VARCHAR(50),
    transaction_id VARCHAR(100),
    FOREIGN KEY (id_rdv) REFERENCES rendez_vous(id_rdv)
);

-- Table facture
CREATE TABLE facture (
    id_facture INT AUTO_INCREMENT PRIMARY KEY,
    id_paiement INT,
    date_facture DATE,
    montant_total DECIMAL(8,2),
    statut ENUM('envoyée', 'payée', 'en_retard') DEFAULT 'envoyée',
    FOREIGN KEY (id_paiement) REFERENCES paiement(id_paiement)
);

-- Table chat
CREATE TABLE chat (
    id_chat INT AUTO_INCREMENT PRIMARY KEY,
    id_rdv INT,
    message TEXT,
    date_heure DATETIME,
    expediteur ENUM('patient', 'docteur'),
    FOREIGN KEY (id_rdv) REFERENCES rendez_vous(id_rdv)
);
INSERT INTO specialite (nom_specialite) VALUES
('Généraliste'),
('Cardiologue'),
('Dermatologue'),
('Pédiatre'),
('Gynécologue'),
('Psychiatre'),
('ORL'),
('Ophtalmologue'),
('Neurologue'),
('Urologue'),
('Gastro-entérologue'),
('Rhumatologue'),
('Endocrinologue'),
('Hématologue'),
('Néphrologue'),
('Oncologue'),
('Pneumologue'),
('Radiologue'),
('Médecin du sport'),
('Médecin du travail'),
('Allergologue'),
('Anesthésiste'),
('Chirurgien général'),
('Chirurgien orthopédique'),
('Chirurgien plastique'),
('Chirurgien cardiovasculaire'),
('Chirurgien digestif'),
('Chirurgien maxillo-facial'),
('Dentiste'),
('Infectiologue'),
('Médecin esthétique'),
('Gériatre'),
('Médecin interne'),
('Médecin légiste'),
('Nutritionniste'),
('Pédopsychiatre'),
('Psychologue'),
('Sexologue'),
('Médecin urgentiste'),
('Médecin réanimateur'),
('Phlébologue'),
('Podologue');

