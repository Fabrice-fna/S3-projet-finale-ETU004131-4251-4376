 CREATE DATABASE IF NOT EXISTS bngrc_dons DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE bngrc_dons;

CREATE TABLE IF NOT EXISTS regions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL UNIQUE,
    description TEXT,
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    date_modification TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS villes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL UNIQUE,
    region_id INT,
    description TEXT,
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    date_modification TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (region_id) REFERENCES regions(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ===============================
-- Données statiques Madagascar
-- ===============================
-- 23 régions
INSERT IGNORE INTO regions (nom, description) VALUES
('Alaotra-Mangoro', 'Région (chef-lieu: Ambatondrazaka)'),
('Analamanga', 'Région (chef-lieu: Antananarivo)'),
('Analanjirofo', 'Région (chef-lieu: Fénérive Est)'),
('Androy', 'Région (chef-lieu: Ambovombe)'),
('Anosy', 'Région (chef-lieu: Taolagnaro)'),
('Atsimo-Andrefana', 'Région (chef-lieu: Toliara)'),
('Atsimo-Atsinanana', 'Région (chef-lieu: Farafangana)'),
('Atsinanana', 'Région (chef-lieu: Toamasina)'),
('Betsiboka', 'Région (chef-lieu: Maevatanana)'),
('Boeny', 'Région (chef-lieu: Mahajanga)'),
('Bongolava', 'Région (chef-lieu: Tsiroanomandidy)'),
('Diana', 'Région (chef-lieu: Antsiranana)'),
('Fitovinany', 'Région (chef-lieu: Mananjary)'),
('Haute Matsiatra', 'Région (chef-lieu: Fianarantsoa)'),
('Ihorombe', 'Région (chef-lieu: Ihosy)'),
('Itasy', 'Région (chef-lieu: Miarinarivo)'),
('Melaky', 'Région (chef-lieu: Maintirano)'),
('Menabe', 'Région (chef-lieu: Morondava)'),
('Sava', 'Région (chef-lieu: Sambava)'),
('Sofia', 'Région (chef-lieu: Antsohihy)'),
('Vakinankaratra', 'Région (chef-lieu: Antsirabe)'),
('Vatovavy', 'Région (chef-lieu: Manakara)'),
('Amoron\'i Mania', 'Région (chef-lieu: Ambositra)');

-- Villes principales (liste non exhaustive) liées aux régions
INSERT IGNORE INTO villes (nom, region_id, description) VALUES
('Antananarivo', (SELECT id FROM regions WHERE nom='Analamanga'), 'Chef-lieu'),
('Ambohidratrimo', (SELECT id FROM regions WHERE nom='Analamanga'), ''),
('Anjozorobe', (SELECT id FROM regions WHERE nom='Analamanga'), ''),
('Manjakandriana', (SELECT id FROM regions WHERE nom='Analamanga'), ''),

('Antsirabe', (SELECT id FROM regions WHERE nom='Vakinankaratra'), 'Chef-lieu'),
('Ambatolampy', (SELECT id FROM regions WHERE nom='Vakinankaratra'), ''),
('Betafo', (SELECT id FROM regions WHERE nom='Vakinankaratra'), ''),
('Faratsiho', (SELECT id FROM regions WHERE nom='Vakinankaratra'), ''),

('Miarinarivo', (SELECT id FROM regions WHERE nom='Itasy'), 'Chef-lieu'),
('Arivonimamo', (SELECT id FROM regions WHERE nom='Itasy'), ''),
('Soavinandriana', (SELECT id FROM regions WHERE nom='Itasy'), ''),

('Tsiroanomandidy', (SELECT id FROM regions WHERE nom='Bongolava'), 'Chef-lieu'),
('Fenoarivobe', (SELECT id FROM regions WHERE nom='Bongolava'), ''),

('Ambatondrazaka', (SELECT id FROM regions WHERE nom='Alaotra-Mangoro'), 'Chef-lieu'),
('Moramanga', (SELECT id FROM regions WHERE nom='Alaotra-Mangoro'), ''),
('Amparafaravola', (SELECT id FROM regions WHERE nom='Alaotra-Mangoro'), ''),

('Fénérive Est', (SELECT id FROM regions WHERE nom='Analanjirofo'), 'Chef-lieu'),
('Maroantsetra', (SELECT id FROM regions WHERE nom='Analanjirofo'), ''),
('Mananara Nord', (SELECT id FROM regions WHERE nom='Analanjirofo'), ''),
('Soanierana Ivongo', (SELECT id FROM regions WHERE nom='Analanjirofo'), ''),

('Toamasina', (SELECT id FROM regions WHERE nom='Atsinanana'), 'Chef-lieu'),
('Brickaville', (SELECT id FROM regions WHERE nom='Atsinanana'), ''),
('Vatomandry', (SELECT id FROM regions WHERE nom='Atsinanana'), ''),
('Fenoarivo Atsinanana', (SELECT id FROM regions WHERE nom='Atsinanana'), ''),

('Antsiranana', (SELECT id FROM regions WHERE nom='Diana'), 'Chef-lieu'),
('Nosy Be', (SELECT id FROM regions WHERE nom='Diana'), ''),
('Ambilobe', (SELECT id FROM regions WHERE nom='Diana'), ''),
('Ambanja', (SELECT id FROM regions WHERE nom='Diana'), ''),

('Sambava', (SELECT id FROM regions WHERE nom='Sava'), 'Chef-lieu'),
('Antalaha', (SELECT id FROM regions WHERE nom='Sava'), ''),
('Vohemar', (SELECT id FROM regions WHERE nom='Sava'), ''),
('Andapa', (SELECT id FROM regions WHERE nom='Sava'), ''),

('Mahajanga', (SELECT id FROM regions WHERE nom='Boeny'), 'Chef-lieu'),
('Marovoay', (SELECT id FROM regions WHERE nom='Boeny'), ''),
('Ambato-Boeny', (SELECT id FROM regions WHERE nom='Boeny'), ''),

('Maevatanana', (SELECT id FROM regions WHERE nom='Betsiboka'), 'Chef-lieu'),
('Tsaratanana', (SELECT id FROM regions WHERE nom='Betsiboka'), ''),
('Kandreho', (SELECT id FROM regions WHERE nom='Betsiboka'), ''),

('Maintirano', (SELECT id FROM regions WHERE nom='Melaky'), 'Chef-lieu'),
('Besalampy', (SELECT id FROM regions WHERE nom='Melaky'), ''),

('Antsohihy', (SELECT id FROM regions WHERE nom='Sofia'), 'Chef-lieu'),
('Mandritsara', (SELECT id FROM regions WHERE nom='Sofia'), ''),
('Bealanana', (SELECT id FROM regions WHERE nom='Sofia'), ''),

('Morondava', (SELECT id FROM regions WHERE nom='Menabe'), 'Chef-lieu'),
('Mahabo', (SELECT id FROM regions WHERE nom='Menabe'), ''),
('Belo sur Tsiribihina', (SELECT id FROM regions WHERE nom='Menabe'), ''),

('Toliara', (SELECT id FROM regions WHERE nom='Atsimo-Andrefana'), 'Chef-lieu'),
('Morombe', (SELECT id FROM regions WHERE nom='Atsimo-Andrefana'), ''),
('Betioky Sud', (SELECT id FROM regions WHERE nom='Atsimo-Andrefana'), ''),

('Ambovombe', (SELECT id FROM regions WHERE nom='Androy'), 'Chef-lieu'),
('Bekily', (SELECT id FROM regions WHERE nom='Androy'), ''),

('Taolagnaro', (SELECT id FROM regions WHERE nom='Anosy'), 'Chef-lieu (Fort-Dauphin)'),
('Amboasary Sud', (SELECT id FROM regions WHERE nom='Anosy'), ''),

('Farafangana', (SELECT id FROM regions WHERE nom='Atsimo-Atsinanana'), 'Chef-lieu'),
('Vangaindrano', (SELECT id FROM regions WHERE nom='Atsimo-Atsinanana'), ''),

('Fianarantsoa', (SELECT id FROM regions WHERE nom='Haute Matsiatra'), 'Chef-lieu'),
('Ambalavao', (SELECT id FROM regions WHERE nom='Haute Matsiatra'), ''),
('Ambohimahasoa', (SELECT id FROM regions WHERE nom='Haute Matsiatra'), ''),

('Ambositra', (SELECT id FROM regions WHERE nom="Amoron'i Mania"), 'Chef-lieu'),
('Manandriana', (SELECT id FROM regions WHERE nom="Amoron'i Mania"), ''),

('Ihosy', (SELECT id FROM regions WHERE nom='Ihorombe'), 'Chef-lieu'),
('Ivohibe', (SELECT id FROM regions WHERE nom='Ihorombe'), ''),

('Manakara', (SELECT id FROM regions WHERE nom='Vatovavy'), 'Chef-lieu'),
('Ifanadiana', (SELECT id FROM regions WHERE nom='Vatovavy'), ''),

('Mananjary', (SELECT id FROM regions WHERE nom='Fitovinany'), 'Chef-lieu'),
('Vohipeno', (SELECT id FROM regions WHERE nom='Fitovinany'), '');

CREATE TABLE IF NOT EXISTS types_besoins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(50) NOT NULL UNIQUE,
    categorie ENUM('nature', 'materiau', 'argent') NOT NULL,
    unite VARCHAR(20) NOT NULL,
    description TEXT,
    prix_unitaire DECIMAL(12,2) NULL DEFAULT NULL,
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO types_besoins (nom, categorie, unite, description, prix_unitaire) VALUES
('Riz', 'nature', 'kg', 'Riz blanc pour alimentation', 3000),
('Huiles', 'nature', 'L', 'Huile de cuisson', 9000),
('Sucre', 'nature', 'kg', 'Sucre en poudre', 4000),
('Sel', 'nature', 'kg', 'Sel de cuisine', 1000),
('Farine', 'nature', 'kg', 'Farine de blé', 3500),
('Tôle', 'materiau', 'piece', 'Tôle de toit', 25000),
('Bois', 'materiau', 'piece', 'Bois de construction', 15000),
('Clou', 'materiau', 'kg', 'Clous de construction', 8000),
('Ciment', 'materiau', 'sac', 'Sacs de ciment', 30000),
('Sable', 'materiau', 'm3', 'Sable pour construction', 70000),
('Argent', 'argent', 'MGA', 'Aide financière en Ariary', NULL);

CREATE TABLE IF NOT EXISTS besoins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    is_initial TINYINT(1) NOT NULL DEFAULT 0,
    ville_id INT NOT NULL,
    type_besoin_id INT NOT NULL,
    quantite_requise DECIMAL(12,2) NOT NULL DEFAULT 0,
    quantite_attribuee DECIMAL(12,2) NOT NULL DEFAULT 0,
    prix_unitaire DECIMAL(12,2) NULL DEFAULT NULL,
    description TEXT,
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    date_modification TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (ville_id) REFERENCES villes(id) ON DELETE CASCADE,
    FOREIGN KEY (type_besoin_id) REFERENCES types_besoins(id) ON DELETE CASCADE,
    UNIQUE KEY unique_ville_besoin (ville_id, type_besoin_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Note: les besoins/dons/attributions se gèrent via l'interface.
-- La base est livrée avec une liste statique de régions et villes de Madagascar.

CREATE TABLE IF NOT EXISTS dons (
    id INT AUTO_INCREMENT PRIMARY KEY,
    is_initial TINYINT(1) NOT NULL DEFAULT 0,
    type_besoin_id INT NOT NULL,
    quantite DECIMAL(12,2) NOT NULL DEFAULT 0,
    quantite_attribuee DECIMAL(12,2) NOT NULL DEFAULT 0,
    source_don VARCHAR(200),
    description TEXT,
    date_reception DATE NOT NULL,
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    date_modification TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (type_besoin_id) REFERENCES types_besoins(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ===============================
-- Paramètres & Vente de dons
-- ===============================

CREATE TABLE IF NOT EXISTS parametres (
    cle VARCHAR(100) PRIMARY KEY,
    valeur VARCHAR(255) NOT NULL,
    description TEXT,
    date_modification TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;



CREATE TABLE IF NOT EXISTS pourcentage_ventes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    taux DECIMAL(5,2) NOT NULL,
    actif TINYINT(1) NOT NULL DEFAULT 1,
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Valeur par défaut: décote 10%
INSERT INTO pourcentage_ventes (nom, taux, actif)
SELECT 'Décote standard', 10.00, 1
WHERE NOT EXISTS (SELECT 1 FROM pourcentage_ventes);

-- Taux de décote global (%) appliqué lors de la vente d'un don (don -> argent)
INSERT IGNORE INTO parametres (cle, valeur, description)
VALUES ('taux_decote_vente', '10', 'Décote (%) appliquée lors de la conversion d\'un don en argent');

-- Valeurs initiales pour le dashboard (indépendantes des enregistrements)
INSERT IGNORE INTO parametres (cle, valeur, description) VALUES 
('initial_total_besoins', '0', 'Valeur initiale du total des besoins (MGA)'),
('initial_dons_argent', '0', 'Valeur initiale des dons argent reçus'),
('initial_achats', '0', 'Valeur initiale des achats réalisés'),
('initial_dons_dispatches', '0', 'Valeur initiale des dons dispatchés');

CREATE TABLE IF NOT EXISTS ventes_dons (
    id INT AUTO_INCREMENT PRIMARY KEY,
    don_id INT NOT NULL,
    pourcentage_id INT NULL,
    quantite_vendue DECIMAL(12,2) NOT NULL,
    prix_unitaire DECIMAL(12,2) NOT NULL,
    montant_brut DECIMAL(12,2) NOT NULL,
    taux_decote DECIMAL(5,2) NOT NULL,
    montant_net DECIMAL(12,2) NOT NULL,
    don_argent_id INT NULL,
    date_vente TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (don_id) REFERENCES dons(id) ON DELETE CASCADE,
    FOREIGN KEY (pourcentage_id) REFERENCES pourcentage_ventes(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ===============================
-- Données standard (à déterminer) pour réinitialisation
-- Ces tables servent de "référence" et ne doivent PAS être supprimées
-- ===============================

CREATE TABLE IF NOT EXISTS dons_standard LIKE dons;
CREATE TABLE IF NOT EXISTS besoins_standard LIKE besoins;

CREATE TABLE IF NOT EXISTS attributions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    besoin_id INT NOT NULL,
    don_id INT NOT NULL,
    quantite_attribuee DECIMAL(12,2) NOT NULL,
    date_attribution TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (besoin_id) REFERENCES besoins(id) ON DELETE CASCADE,
    FOREIGN KEY (don_id) REFERENCES dons(id) ON DELETE CASCADE,
    UNIQUE KEY unique_besoin_don (besoin_id, don_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS utilisateurs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL UNIQUE,
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE OR REPLACE VIEW vue_besoins_villes AS
SELECT 
    v.id AS ville_id,
    v.nom AS ville_nom,
    tb.nom AS type_besoin,
    tb.categorie,
    tb.unite,
    b.quantite_requise,
    b.quantite_attribuee,
    (b.quantite_requise - b.quantite_attribuee) AS reste_besoin,
    CASE 
        WHEN b.quantite_requise = 0 THEN 0 
        ELSE ROUND((b.quantite_attribuee / b.quantite_requise) * 100, 2)
    END AS pourcentage_rempli
FROM villes v
LEFT JOIN besoins b ON v.id = b.ville_id
LEFT JOIN types_besoins tb ON b.type_besoin_id = tb.id
ORDER BY v.nom, tb.categorie, tb.nom;

CREATE OR REPLACE VIEW vue_dons_disponibles AS
SELECT 
    d.id AS don_id,
    tb.nom AS type_besoin,
    tb.categorie,
    tb.unite,
    d.quantite,
    d.quantite_attribuee,
    (d.quantite - d.quantite_attribuee) AS quantite_disponible,
    d.source_don,
    d.date_reception
FROM dons d
LEFT JOIN types_besoins tb ON d.type_besoin_id = tb.id
WHERE (d.quantite - d.quantite_attribuee) > 0
ORDER BY d.date_reception DESC;

CREATE OR REPLACE VIEW vue_attributions AS
SELECT 
    a.id,
    a.quantite_attribuee,
    a.date_attribution,
    v.nom AS ville_nom,
    tb_b.nom AS type_besoin,
    tb_b.unite,
    tb_d.nom AS don_type,
    d.source_don,
    d.date_reception
FROM attributions a
JOIN besoins b ON a.besoin_id = b.id
JOIN villes v ON b.ville_id = v.id
JOIN types_besoins tb_b ON b.type_besoin_id = tb_b.id
JOIN dons d ON a.don_id = d.id
JOIN types_besoins tb_d ON d.type_besoin_id = tb_d.id
ORDER BY a.date_attribution DESC;

DELIMITER //

CREATE PROCEDURE IF NOT EXISTS verifier_attribution_don(
    IN p_don_id INT,
    IN p_quantite DECIMAL(12,2)
)
BEGIN
    SELECT 
        d.id AS don_id,
        (d.quantite - d.quantite_attribuee) AS disponible,
        p_quantite AS demande,
        CASE 
            WHEN (d.quantite - d.quantite_attribuee) >= p_quantite THEN 'OK'
            ELSE 'INSUFFISANT'
        END AS statut;
END //

CREATE PROCEDURE IF NOT EXISTS attribuer_don(
    IN p_besoin_id INT,
    IN p_don_id INT,
    IN p_quantite DECIMAL(12,2),
    OUT p_resultat VARCHAR(50),
    OUT p_message TEXT
)
BEGIN
    DECLARE v_don_disponible DECIMAL(12,2);
    DECLARE v_besoin_reste DECIMAL(12,2);
    DECLARE v_quantite_attribuer DECIMAL(12,2);
    
    SELECT (quantite - quantite_attribuee) INTO v_don_disponible 
    FROM dons WHERE id = p_don_id;
    
    SELECT (quantite_requise - quantite_attribuee) INTO v_besoin_reste 
    FROM besoins WHERE id = p_besoin_id;
    
    SET v_quantite_attribuer = LEAST(v_don_disponible, v_besoin_reste, p_quantite);
    
    IF v_quantite_attribuer <= 0 THEN
        SET p_resultat = 'ERREUR';
        SET p_message = 'Aucun don ou besoin disponible';
    ELSE
        INSERT INTO attributions (besoin_id, don_id, quantite_attribuee)
        VALUES (p_besoin_id, p_don_id, v_quantite_attribuer)
        ON DUPLICATE KEY UPDATE quantite_attribuee = quantite_attribuee + v_quantite_attribuer;
        
        UPDATE dons SET quantite_attribuee = quantite_attribuee + v_quantite_attribuer
        WHERE id = p_don_id;
        
        UPDATE besoins SET quantite_attribuee = quantite_attribuee + v_quantite_attribuer
        WHERE id = p_besoin_id;
        
        SET p_resultat = 'SUCCES';
        SET p_message = CONCAT('Attribution de ', v_quantite_attribuer, ' réussie');
    END IF;
END //

DELIMITER ;

ALTER TABLE besoins ADD COLUMN prix_unitaire DECIMAL(12,2) NULL DEFAULT NULL AFTER quantite_attribuee;

CREATE TABLE IF NOT EXISTS achats (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ville_id INT NOT NULL,
    besoin_id INT NOT NULL,
    quantite DECIMAL(12,2) NOT NULL,
    prix_unitaire DECIMAL(12,2) NOT NULL,
    montant_total DECIMAL(12,2) NOT NULL,
    date_achat TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (ville_id) REFERENCES villes(id) ON DELETE CASCADE,
    FOREIGN KEY (besoin_id) REFERENCES besoins(id) ON DELETE CASCADE,
    INDEX idx_ville (ville_id),
    INDEX idx_besoin (besoin_id),
    INDEX idx_date (date_achat)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE OR REPLACE VIEW vue_achats AS
SELECT 
    a.id,
    a.ville_id,
    v.nom AS ville_nom,
    a.besoin_id,
    tb.nom AS type_besoin,
    tb.categorie,
    tb.unite,
    a.quantite,
    a.prix_unitaire,
    a.montant_total,
    a.date_achat
FROM achats a
JOIN villes v ON a.ville_id = v.id
JOIN besoins b ON a.besoin_id = b.id
JOIN types_besoins tb ON b.type_besoin_id = tb.id
ORDER BY a.date_achat DESC;

CREATE OR REPLACE VIEW vue_dashboard_v2 AS
SELECT 
    v.id AS ville_id,
    v.nom AS ville_nom,
    -- Total des besoins (montant)
    COALESCE(SUM(b.quantite_requise * b.prix_unitaire), 0) AS total_besoins_montant,
    -- Total des besoins satisfaits (montant) - via attributions
    COALESCE(SUM(b.quantite_attribuee * b.prix_unitaire), 0) AS total_satisfait_montant,
    -- Total des dons reçus (montant pour argent, quantité pour nature/materiau)
    COALESCE(SUM(CASE WHEN tb.categorie = 'argent' THEN d.quantite ELSE 0 END), 0) AS total_dons_argent,
    COALESCE(SUM(CASE WHEN tb.categorie != 'argent' THEN d.quantite ELSE 0 END), 0) AS total_dons_nature,
    -- Total des dons attribués (dispatchés)
    COALESCE(SUM(CASE WHEN tb.categorie = 'argent' THEN d.quantite_attribuee ELSE 0 END), 0) AS total_dons_argent_dispatch,
    -- Total des achats réalisés
    COALESCE(SUM(a.montant_total), 0) AS total_achats
FROM villes v
LEFT JOIN besoins b ON v.id = b.ville_id
LEFT JOIN types_besoins tb ON b.type_besoin_id = tb.id
LEFT JOIN attributions attr ON b.id = attr.besoin_id
LEFT JOIN dons d ON attr.don_id = d.id
LEFT JOIN achats a ON v.id = a.ville_id
GROUP BY v.id, v.nom;

DELIMITER //

CREATE PROCEDURE IF NOT EXISTS faire_achat(
    IN p_ville_id INT,
    IN p_besoin_id INT,
    IN p_quantite DECIMAL(12,2),
    OUT p_resultat VARCHAR(50),
    OUT p_message TEXT
)
BEGIN
    DECLARE v_prix_unitaire DECIMAL(12,2);
    DECLARE v_montant_total DECIMAL(12,2);
    DECLARE v_dons_argent_disponibles DECIMAL(12,2);
    DECLARE v_besoin_reste DECIMAL(12,2);
    
    SELECT prix_unitaire INTO v_prix_unitaire 
    FROM besoins WHERE id = p_besoin_id;
    
    IF v_prix_unitaire IS NULL OR v_prix_unitaire = 0 THEN
        SET p_resultat = 'ERREUR';
        SET p_message = 'Le besoin n''a pas de prix unitaire défini';
    ELSE
        SET v_montant_total = p_quantite * v_prix_unitaire;
        
        SELECT COALESCE(SUM(d.quantite - d.quantite_attribuee), 0) INTO v_dons_argent_disponibles
        FROM dons d
        JOIN types_besoins tb ON d.type_besoin_id = tb.id
        WHERE tb.categorie = 'argent';
        
        SELECT (quantite_requise - quantite_attribuee) INTO v_besoin_reste
        FROM besoins WHERE id = p_besoin_id;
        
        IF v_dons_argent_disponibles < v_montant_total THEN
            SET p_resultat = 'ERREUR';
            SET p_message = CONCAT('Fonds insuffisants. Disponibles: ', v_dons_argent_disponibles, ' MGA, Demandés: ', v_montant_total, ' MGA');
        ELSEIF p_quantite > v_besoin_reste THEN
            SET p_resultat = 'ERREUR';
            SET p_message = CONCAT('Quantité excède le besoin. Restant: ', v_besoin_reste);
        ELSE
            INSERT INTO achats (ville_id, besoin_id, quantite, prix_unitaire, montant_total)
            VALUES (p_ville_id, p_besoin_id, p_quantite, v_prix_unitaire, v_montant_total);
            
            UPDATE besoins SET quantite_attribuee = quantite_attribuee + p_quantite
            WHERE id = p_besoin_id;
            
            UPDATE dons d
            JOIN types_besoins tb ON d.type_besoin_id = tb.id
            SET d.quantite_attribuee = d.quantite_attribuee + v_montant_total
            WHERE tb.categorie = 'argent'
            AND (d.quantite - d.quantite_attribuee) >= v_montant_total
            LIMIT 1;
            
            SET p_resultat = 'SUCCES';
            SET p_message = CONCAT('Achat de ', p_quantite, ' pour ', v_montant_total, ' MGA enregistré avec succès');
        END IF;
    END IF;
END //

DELIMITER ;

CREATE OR REPLACE VIEW vue_stats_globales AS
SELECT 
    -- Total des besoins en montant
    (SELECT COALESCE(SUM(quantite_requise * prix_unitaire), 0) FROM besoins) AS total_besoins,
    -- Total des besoins satisfaits en montant
    (SELECT COALESCE(SUM(quantite_attribuee * prix_unitaire), 0) FROM besoins) AS total_satisfait,
    -- Total des dons en argent reçus
    (SELECT COALESCE(SUM(d.quantite), 0) FROM dons d JOIN types_besoins tb ON d.type_besoin_id = tb.id WHERE tb.categorie = 'argent') AS total_dons_argent,
    -- Total des dons en argent dispatchés
    (SELECT COALESCE(SUM(d.quantite_attribuee), 0) FROM dons d JOIN types_besoins tb ON d.type_besoin_id = tb.id WHERE tb.categorie = 'argent') AS total_dons_argent_dispatch,
    -- Total des achats réalisés
    (SELECT COALESCE(SUM(montant_total), 0) FROM achats) AS total_achats,
    -- Nombre de villes
    (SELECT COUNT(*) FROM villes) AS nb_villes,
    -- Nombre de besoins
    (SELECT COUNT(*) FROM besoins) AS nb_besoins,
    -- Nombre de dons
    (SELECT COUNT(*) FROM dons) AS nb_dons,
    -- Nombre d'attributions
    (SELECT COUNT(*) FROM attributions) AS nb_attributions,
    -- Nombre d'achats
    (SELECT COUNT(*) FROM achats) AS nb_achats;

