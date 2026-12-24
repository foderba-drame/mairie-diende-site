CREATE DATABASE IF NOT EXISTS mairie_diende_vitrine CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE mairie_diende_vitrine;

-- Import sans suppression de tables : les autres applications de la mairie restent intactes.

CREATE TABLE IF NOT EXISTS admins (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(150) NOT NULL,
 username VARCHAR(80) NOT NULL UNIQUE,
 password_hash VARCHAR(255) NOT NULL,
 role ENUM('admin','editor') NOT NULL DEFAULT 'editor',
 active TINYINT(1) NOT NULL DEFAULT 1,
 created_at DATETIME NOT NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS settings (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 setting_key VARCHAR(100) NOT NULL UNIQUE,
 setting_value TEXT NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS content (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 type ENUM('news','decisions','projects','pages') NOT NULL,
 title VARCHAR(220) NOT NULL,
 slug VARCHAR(240) NOT NULL,
 summary TEXT NULL,
 body LONGTEXT NOT NULL,
 category VARCHAR(120) NULL,
 image VARCHAR(255) NULL,
 status ENUM('draft','published') NOT NULL DEFAULT 'draft',
 published_at DATETIME NULL,
 created_at DATETIME NOT NULL,
 updated_at DATETIME NULL,
 INDEX idx_content_type_status(type,status),
 INDEX idx_content_published(published_at)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS services (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 title VARCHAR(220) NOT NULL,
 description TEXT NULL,
 requirements TEXT NULL,
 hours VARCHAR(255) NULL,
 contact VARCHAR(255) NULL,
 sort_order INT NOT NULL DEFAULT 0,
 status ENUM('draft','published') NOT NULL DEFAULT 'draft',
 created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS documents (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 title VARCHAR(220) NOT NULL,
 category VARCHAR(100) NOT NULL DEFAULT 'Autre',
 document_date DATE NULL,
 description VARCHAR(500) NULL,
 file VARCHAR(255) NOT NULL,
 status ENUM('draft','published') NOT NULL DEFAULT 'draft',
 created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS gallery (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 caption VARCHAR(220) NULL,
 image VARCHAR(255) NOT NULL,
 status ENUM('draft','published') NOT NULL DEFAULT 'draft',
 created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS messages (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(150) NOT NULL,
 email VARCHAR(190) NOT NULL,
 subject VARCHAR(190) NULL,
 message TEXT NOT NULL,
 is_read TINYINT(1) NOT NULL DEFAULT 0,
 created_at DATETIME NOT NULL
) ENGINE=InnoDB;

-- Compte initial : admin / Mairie@2026!
INSERT INTO admins(name,username,password_hash,role,active,created_at)
VALUES('Administrateur mairie','admin','$2y$12$3hoEMNN7nK8H/9dEuJwu6uAEq3OqIgMaG3twJbm4KrCUhZ9FTPySy','admin',1,NOW())
ON DUPLICATE KEY UPDATE username=username;

INSERT INTO settings(setting_key,setting_value) VALUES
('site_name','Mairie de Diendé'),
('tagline','Une commune engagée pour son développement et le bien-être de ses habitants.'),
('hero_title','Diendé, une commune tournée vers l’avenir'),
('hero_text','Découvrez les actualités, les services municipaux, les projets et les initiatives qui font vivre notre territoire.'),
('address','Mairie de Diendé, Région de Sédhiou, Sénégal'),
('phone','À renseigner par la mairie'),
('email','À renseigner par la mairie'),
('hours','À compléter par la mairie')
ON DUPLICATE KEY UPDATE setting_value=VALUES(setting_value);

INSERT INTO services(title,description,requirements,hours,contact,sort_order,status) VALUES
('État civil','Informations relatives aux actes et formalités d’état civil. Veuillez confirmer les conditions exactes auprès du service.','À compléter selon la démarche et la réglementation en vigueur.','À confirmer auprès de la mairie','Secrétariat de la mairie',1,'published'),
('Légalisation et certification','Renseignements sur les demandes de légalisation et de certification de documents.','Présenter les documents originaux et les pièces demandées par le service.','À confirmer auprès de la mairie','Secrétariat de la mairie',2,'published'),
('Urbanisme et occupation du domaine public','Informations et orientation pour les demandes liées à l’aménagement et à l’occupation du domaine public.','Dossier à confirmer auprès du service compétent.','À confirmer auprès de la mairie','Service technique',3,'published'),
('Accueil et orientation','Accueil des citoyens, réception des demandes et orientation vers les services compétents.','Aucune pièce préalable pour une demande d’information.','À confirmer auprès de la mairie','Accueil mairie',4,'published');

-- Présentation du maire et image d'accueil (valeurs modifiables depuis l'administration)
INSERT INTO settings(setting_key,setting_value) VALUES
('mayor_name','Doura CISSE'),
('mayor_term','2022'),
('mayor_presentation','M. Doura Cissé a été élu maire de la commune de Diendé en 2022.')
ON DUPLICATE KEY UPDATE setting_value=VALUES(setting_value);
