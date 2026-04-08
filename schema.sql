-- 0) Sélectionner la base
USE nyxea_db;

-- 1) Table Client
CREATE TABLE client (
  id_client INT AUTO_INCREMENT PRIMARY KEY,
  nom_c VARCHAR(100) NOT NULL,
  tel_c VARCHAR(20),
  user_c VARCHAR(50),
  UNIQUE INDEX(idx_user_c)(user_c)
);

-- 2) Table Intervenants externes
CREATE TABLE intervenants_externes (
  id_intervenant INT AUTO_INCREMENT PRIMARY KEY,
  nom_i VARCHAR(100) NOT NULL,
  prenom_i VARCHAR(100),
  fonction_i VARCHAR(100),
  honoraire_i DECIMAL(10,2)
);

-- 3) Table Projet
CREATE TABLE projet (
  code_projet INT AUTO_INCREMENT PRIMARY KEY,
  libelle_p VARCHAR(150) NOT NULL,
  chef_projet INT, 
    -- peut référencer un salarié ou un intervenant ; à ajuster selon ton modèle
  date_debut_p DATE,
  domaine_p VARCHAR(100),
  dates_interventions_p TEXT,
  etat_avancement_p VARCHAR(50),
  FOREIGN KEY (chef_projet) REFERENCES salaries(id_salarie)
    ON DELETE SET NULL
);

-- 4) Table Salariés
CREATE TABLE salaries (
  id_salarie INT AUTO_INCREMENT PRIMARY KEY,
  nom_s VARCHAR(100) NOT NULL,
  prenom_s VARCHAR(100),
  poste_s VARCHAR(100)
);
