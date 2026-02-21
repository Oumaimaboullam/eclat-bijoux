-- ============================================
-- Éclat Bijoux - Schéma de Base de Données
-- Boutique en ligne — Maroc (MAD)
-- ============================================

DROP DATABASE IF EXISTS eclat_bijoux;
CREATE DATABASE eclat_bijoux CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE eclat_bijoux;

-- ---- Utilisateurs ----
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20) DEFAULT NULL,
    address TEXT DEFAULT NULL,
    city VARCHAR(100) DEFAULT NULL,
    postal_code VARCHAR(10) DEFAULT NULL,
    role ENUM('client', 'admin') DEFAULT 'client',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ---- Catégories ----
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(120) NOT NULL UNIQUE,
    description TEXT DEFAULT NULL,
    image VARCHAR(255) DEFAULT NULL,
    parent_id INT DEFAULT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (parent_id) REFERENCES categories(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ---- Produits ----
CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(200) NOT NULL,
    slug VARCHAR(220) NOT NULL UNIQUE,
    description TEXT DEFAULT NULL,
    price DECIMAL(10,2) NOT NULL,
    old_price DECIMAL(10,2) DEFAULT NULL,
    material VARCHAR(100) DEFAULT NULL,
    stone VARCHAR(100) DEFAULT NULL,
    size_guide TEXT DEFAULT NULL,
    stock INT NOT NULL DEFAULT 0,
    category_id INT DEFAULT NULL,
    featured TINYINT(1) DEFAULT 0,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ---- Images Produits ----
CREATE TABLE product_images (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT NOT NULL,
    image_path VARCHAR(255) NOT NULL,
    is_primary TINYINT(1) DEFAULT 0,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---- Commandes ----
CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    total DECIMAL(10,2) NOT NULL,
    shipping_cost DECIMAL(10,2) DEFAULT 0.00,
    status ENUM('en_attente', 'en_preparation', 'expedie', 'livre', 'annule') DEFAULT 'en_attente',
    shipping_address TEXT NOT NULL,
    shipping_city VARCHAR(100) DEFAULT NULL,
    shipping_postal_code VARCHAR(10) DEFAULT NULL,
    tracking_number VARCHAR(100) DEFAULT NULL,
    notes TEXT DEFAULT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---- Articles de Commande ----
CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    unit_price DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---- Liste de Souhaits ----
CREATE TABLE wishlist (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_wish (user_id, product_id),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---- Panier ----
CREATE TABLE cart_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT DEFAULT NULL,
    session_id VARCHAR(255) DEFAULT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB;


-- =====================================================================
-- DONNÉES INITIALES — Maroc — Prix en MAD (Dirhams)
-- =====================================================================

-- ============================================
-- 1. UTILISATEURS
-- ============================================

-- Mot de passe bcrypt pour tous : "password"
INSERT INTO users (name, email, password, phone, address, city, postal_code, role, created_at) VALUES
('Administrateur', 'admin@eclat-bijoux.ma', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0522-000001', '12 Boulevard Mohammed V', 'Casablanca', '20000', 'admin', '2025-01-10 09:00:00'),
('Fatima Zahra El Amrani', 'fatima.elamrani@email.ma', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0661-123456', '45 Rue des FAR', 'Casablanca', '20000', 'client', '2025-02-14 10:30:00'),
('Khadija Bennani', 'khadija.bennani@email.ma', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0662-234567', '8 Avenue Hassan II', 'Rabat', '10000', 'client', '2025-03-05 14:15:00'),
('Salma Tazi', 'salma.tazi@email.ma', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0663-345678', '22 Derb Dabachi, Médina', 'Marrakech', '40000', 'client', '2025-03-20 11:00:00'),
('Houda Alaoui', 'houda.alaoui@email.ma', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0664-456789', '15 Boulevard Zerktouni', 'Casablanca', '20100', 'client', '2025-04-02 16:45:00'),
('Nadia Chraibi', 'nadia.chraibi@email.ma', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0665-567890', '3 Place Bab Boujloud', 'Fès', '30000', 'client', '2025-04-18 09:20:00'),
('Imane Berrada', 'imane.berrada@email.ma', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0666-678901', '27 Avenue Mohammed VI', 'Tanger', '90000', 'client', '2025-05-10 13:30:00'),
('Sara Fassi Fihri', 'sara.fassifihri@email.ma', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0667-789012', '10 Boulevard du 20 Août', 'Agadir', '80000', 'client', '2025-05-25 15:10:00'),
('Amina Kettani', 'amina.kettani@email.ma', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0668-890123', '5 Rue Allal Ben Abdellah', 'Meknès', '50000', 'client', '2025-06-08 10:00:00'),
('Yasmine Idrissi', 'yasmine.idrissi@email.ma', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0669-901234', '18 Boulevard Anfa', 'Casablanca', '20000', 'client', '2025-06-22 08:45:00'),
('Rim Bensouda', 'rim.bensouda@email.ma', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0670-012345', '33 Avenue de la Liberté', 'Kénitra', '14000', 'client', '2025-07-04 17:20:00'),
('Zineb Lahlou', 'zineb.lahlou@email.ma', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0671-112233', '7 Rue de Fès', 'Oujda', '60000', 'client', '2025-07-19 12:00:00');


-- ============================================
-- 2. CATÉGORIES PRINCIPALES + SOUS-CATÉGORIES
-- ============================================

-- Catégories principales (id 1-8)
INSERT INTO categories (name, slug, description, image) VALUES
('Bagues', 'bagues', 'Bagues élégantes en or, argent et plaqué or, ornées de pierres précieuses et fines.', 'uploads/categories/bagues.jpg'),
('Colliers', 'colliers', 'Colliers et pendentifs raffinés pour sublimer chaque tenue.', 'uploads/categories/colliers.jpg'),
('Bracelets', 'bracelets', 'Bracelets délicats, joncs et manchettes pour tous les styles.', 'uploads/categories/bracelets.jpg'),
('Boucles d''oreilles', 'boucles-oreilles', 'Boucles d''oreilles pendantes, créoles, puces et dormeuses.', 'uploads/categories/boucles-oreilles.jpg'),
('Montres', 'montres', 'Montres élégantes alliant style et précision.', 'uploads/categories/montres.jpg'),
('Parures', 'parures', 'Ensembles assortis pour les grandes occasions.', 'uploads/categories/parures.jpg'),
('Bijoux Homme', 'bijoux-homme', 'Chevalières, gourmettes et accessoires masculins raffinés.', 'uploads/categories/bijoux-homme.jpg'),
('Bijoux Fantaisie', 'bijoux-fantaisie', 'Bijoux tendance à petits prix pour un style au quotidien.', 'uploads/categories/bijoux-fantaisie.jpg');

-- Sous-catégories Bagues (parent_id = 1)
INSERT INTO categories (name, slug, description, parent_id) VALUES
('Solitaires', 'bagues-solitaires', 'Bagues solitaires classiques et intemporelles.', 1),
('Alliances', 'bagues-alliances', 'Alliances pour célébrer votre union.', 1),
('Bagues de fiançailles', 'bagues-fiancailles', 'Bagues de fiançailles pour le plus beau des oui.', 1),
('Bagues Cocktail', 'bagues-cocktail', 'Bagues imposantes et colorées pour les soirées.', 1);

-- Sous-catégories Colliers (parent_id = 2)
INSERT INTO categories (name, slug, description, parent_id) VALUES
('Pendentifs', 'colliers-pendentifs', 'Pendentifs délicats sur chaînes fines.', 2),
('Sautoirs', 'colliers-sautoirs', 'Sautoirs longs pour un style bohème-chic.', 2),
('Ras-de-cou', 'colliers-ras-de-cou', 'Colliers courts épousant le cou avec élégance.', 2),
('Chaînes', 'colliers-chaines', 'Chaînes en or, argent et plaqué or.', 2);

-- Sous-catégories Bracelets (parent_id = 3)
INSERT INTO categories (name, slug, description, parent_id) VALUES
('Joncs', 'bracelets-joncs', 'Joncs rigides au design épuré ou orné.', 3),
('Bracelets chaîne', 'bracelets-chaine', 'Bracelets à maillons fins ou larges.', 3),
('Manchettes', 'bracelets-manchettes', 'Manchettes larges pour un effet statement.', 3),
('Bracelets Tennis', 'bracelets-tennis', 'Lignes de pierres serties en continu.', 3);

-- Sous-catégories Boucles d'oreilles (parent_id = 4)
INSERT INTO categories (name, slug, description, parent_id) VALUES
('Puces', 'boucles-puces', 'Puces d''oreilles discrètes et raffinées.', 4),
('Créoles', 'boucles-creoles', 'Créoles classiques et revisitées.', 4),
('Pendantes', 'boucles-pendantes', 'Boucles pendantes pour un mouvement gracieux.', 4),
('Dormeuses', 'boucles-dormeuses', 'Dormeuses vintage au charme intemporel.', 4);


-- ============================================
-- 3. PRODUITS — 68 bijoux (prix en MAD)
-- ============================================

INSERT INTO products (name, slug, description, price, old_price, material, stone, stock, category_id, featured, created_at) VALUES

-- ═══════════════════════════════════════
-- BAGUES
-- ═══════════════════════════════════════
('Bague Solitaire Éternité', 'bague-solitaire-eternite',
 'Solitaire serti d''un zircon taille brillant sur un anneau en or 18 carats. Monture à griffes pour un éclat maximal.',
 2800.00, 3400.00, 'Or blanc 18K', 'Zircon brillant', 8, 9, 1, '2025-01-15 10:00:00'),

('Bague Alliance Pavée', 'bague-alliance-pavee',
 'Alliance en or jaune 18 carats pavée de petits zircons sur tout le tour. Idéale en alliance ou bague de cocktail.',
 1950.00, NULL, 'Or jaune 18K', 'Zircons pavés', 10, 10, 0, '2025-01-20 10:00:00'),

('Bague Trilogie Passé-Présent-Futur', 'bague-trilogie-passe-present-futur',
 'Trois pierres taille brillant de tailles croissantes sur un anneau en or blanc 18K. Symbolise les trois temps de votre amour.',
 3200.00, 3800.00, 'Or blanc 18K', 'Zircons trilogie', 5, 11, 1, '2025-02-01 10:00:00'),

('Bague Marguerite Saphir', 'bague-marguerite-saphir',
 'Pierre bleue entourée d''un halo de petits cristaux sur or plaqué. Design floral inspiré de l''Art Déco.',
 450.00, 550.00, 'Plaqué or', 'Saphir synthétique & Cristaux', 12, 12, 1, '2025-02-10 10:00:00'),

('Bague Toi et Moi', 'bague-toi-et-moi-rubis',
 'Design romantique avec deux pierres face à face — un rubis synthétique et un zircon — sur or rose 18K.',
 2400.00, NULL, 'Or rose 18K', 'Rubis synthétique & Zircon', 6, 1, 1, '2025-02-20 10:00:00'),

('Bague Chevalière Onyx', 'bague-chevaliere-onyx',
 'Chevalière en argent massif 925 sertie d''un onyx noir taillé en coussin. Finition polie et brossée.',
 350.00, 420.00, 'Argent 925', 'Onyx noir', 15, 1, 0, '2025-03-01 10:00:00'),

('Bague Émeraude Royale', 'bague-emeraude-royale',
 'Pierre verte taille émeraude sertie sur or jaune 18K avec petits zircons sur les côtés. Allure majestueuse.',
 3500.00, 4000.00, 'Or jaune 18K', 'Émeraude synthétique & Zircons', 4, 12, 1, '2025-03-15 10:00:00'),

('Alliance Ruban Torsadé', 'alliance-ruban-torsade',
 'Alliance en or rose 18K au design torsadé délicat. Simple et élégante pour un amour éternel.',
 1600.00, NULL, 'Or rose 18K', NULL, 12, 10, 0, '2025-03-25 10:00:00'),

('Bague Cocktail Tourmaline', 'bague-cocktail-tourmaline-rose',
 'Grande pierre rose taille ovale sur or rose, entourée d''un double halo de cristaux. Pièce show-stopper.',
 580.00, 720.00, 'Plaqué or rose', 'Tourmaline synthétique & Cristaux', 8, 12, 0, '2025-04-05 10:00:00'),

('Bague Solitaire Poire', 'bague-solitaire-poire',
 'Zircon taille poire monté en solitaire sur or blanc 18K avec anneau délicat. Élégance absolue.',
 2650.00, NULL, 'Or blanc 18K', 'Zircon poire', 6, 9, 0, '2025-04-15 10:00:00'),

('Bague Serpent Bohème', 'bague-serpent-boheme',
 'Bague ajustable en argent 925 représentant un serpent enroulé avec yeux en zircons rouges. Style bohème.',
 180.00, 220.00, 'Argent 925', 'Zircons rouges', 25, 1, 0, '2025-04-25 10:00:00'),

-- ═══════════════════════════════════════
-- COLLIERS
-- ═══════════════════════════════════════
('Collier Rivière Brillante', 'collier-riviere-brillante',
 'Cascade de zircons ronds brillants sertis sur argent 925 rhodié. Un bijou de soirée éblouissant.',
 890.00, 1100.00, 'Argent 925 rhodié', 'Zircons brillants', 6, 2, 1, '2025-01-18 10:00:00'),

('Collier Pendentif Émeraude', 'collier-pendentif-emeraude',
 'Pendentif goutte verte entourée d''un halo de cristaux sur chaîne en argent 925 rhodié.',
 420.00, 520.00, 'Argent 925 rhodié', 'Émeraude synthétique', 10, 13, 0, '2025-02-05 10:00:00'),

('Sautoir Perles Nacrées', 'sautoir-perles-nacrees',
 'Sautoir de 80 cm composé de perles nacrées de culture, nœuds de sécurité entre chaque perle. Fermoir plaqué or.',
 650.00, NULL, 'Plaqué or', 'Perles nacrées', 8, 14, 1, '2025-02-15 10:00:00'),

('Collier Ras-de-Cou Strass', 'collier-ras-de-cou-strass',
 'Choker en argent 925 rhodié serti de strass étincelants. Longueur ajustable de 35 à 40 cm.',
 380.00, 480.00, 'Argent 925 rhodié', 'Strass', 12, 15, 1, '2025-03-01 10:00:00'),

('Pendentif Cœur Rubis', 'pendentif-coeur-rubis',
 'Pierre rouge en forme de cœur entourée de cristaux sur plaqué or rose. Chaîne 42 cm incluse.',
 320.00, NULL, 'Plaqué or rose', 'Rubis synthétique & Cristaux', 15, 13, 0, '2025-03-12 10:00:00'),

('Chaîne Maille Figaro Or', 'chaine-maille-figaro-or',
 'Chaîne maille Figaro en plaqué or, largeur 3mm, longueur 50 cm. Un classique à porter au quotidien.',
 280.00, NULL, 'Plaqué or', NULL, 20, 16, 0, '2025-03-22 10:00:00'),

('Collier Plastron Perles', 'collier-plastron-perles',
 'Plastron spectaculaire composé de 5 rangs de perles et cristaux, reliés par des chaînes plaqué or rose.',
 750.00, 920.00, 'Plaqué or rose', 'Perles & Cristaux', 5, 2, 0, '2025-04-01 10:00:00'),

('Pendentif Croix Zircons', 'pendentif-croix-zircons',
 'Croix en argent 925 rhodié pavée de zircons. Sobre et brillante, livrée avec chaîne 45 cm.',
 290.00, NULL, 'Argent 925 rhodié', 'Zircons', 18, 13, 0, '2025-04-10 10:00:00'),

('Sautoir Multi-Rangs Argent', 'sautoir-multi-rangs-argent',
 'Trois chaînes de longueurs différentes (40, 50, 60 cm) en argent 925 rhodié avec pendentifs géométriques.',
 195.00, 240.00, 'Argent 925 rhodié', NULL, 22, 14, 0, '2025-04-20 10:00:00'),

('Collier Goutte Tanzanite', 'collier-goutte-tanzanite',
 'Pierre bleue-violette taille goutte sur chaîne argent 925 rhodié. Couleur profonde et envoûtante.',
 480.00, NULL, 'Argent 925 rhodié', 'Tanzanite synthétique', 7, 13, 1, '2025-05-01 10:00:00'),

-- ═══════════════════════════════════════
-- BRACELETS
-- ═══════════════════════════════════════
('Bracelet Jonc Torsadé', 'bracelet-jonc-torsade',
 'Jonc en or rose 18K au design torsadé contemporain. Se porte seul ou en accumulation.',
 1450.00, 1800.00, 'Or rose 18K', NULL, 10, 17, 1, '2025-01-22 10:00:00'),

('Bracelet Tennis Zircons', 'bracelet-tennis-zircons',
 'Ligne continue de zircons ronds brillants sertis 4 griffes sur argent 925 rhodié. Fermoir sécurité.',
 690.00, 850.00, 'Argent 925 rhodié', 'Zircons brillants', 8, 20, 1, '2025-02-08 10:00:00'),

('Gourmette Maille Or', 'gourmette-maille-gourmette-or',
 'Gourmette en plaqué or, maille gourmette large de 6mm. Plaque gravable sur demande.',
 350.00, 420.00, 'Plaqué or', NULL, 12, 18, 0, '2025-02-28 10:00:00'),

('Manchette Ajourée Art Déco', 'manchette-ajouree-art-deco',
 'Large manchette (4 cm) en plaqué or avec motifs géométriques ajourés. Pièce architecturale.',
 520.00, NULL, 'Plaqué or', NULL, 6, 19, 1, '2025-03-10 10:00:00'),

('Bracelet Chaîne Forçat Argent', 'bracelet-chaine-forcat-argent',
 'Bracelet chaîne forçat en argent 925 rhodié, 18 cm, avec breloque cœur. Pour tous les jours.',
 120.00, 150.00, 'Argent 925 rhodié', NULL, 30, 18, 0, '2025-03-20 10:00:00'),

('Bracelet Tennis Saphirs', 'bracelet-tennis-saphirs',
 'Alternance de pierres bleues et de zircons sertis sur argent 925 rhodié. Très élégant.',
 580.00, NULL, 'Argent 925 rhodié', 'Saphirs synthétiques & Zircons', 7, 20, 0, '2025-04-02 10:00:00'),

('Jonc Clou Moderne', 'jonc-clou-style-moderne',
 'Jonc rigide en plaqué or rose terminé par une tête et une pointe de clou. Design audacieux.',
 390.00, NULL, 'Plaqué or rose', NULL, 10, 17, 1, '2025-04-12 10:00:00'),

('Bracelet Perles Eau Douce', 'bracelet-perles-eau-douce',
 'Bracelet de 20 perles d''eau douce de 6mm sur fil de soie avec fermoir plaqué or. Douceur nacrée.',
 250.00, 300.00, 'Plaqué or', 'Perles eau douce', 18, 3, 0, '2025-04-22 10:00:00'),

('Manchette Noire & Cristaux', 'manchette-noire-cristaux',
 'Manchette en acier noir ornée de cristaux noirs et blancs en motif chevron. Rock et sophistiquée.',
 340.00, NULL, 'Acier noir', 'Cristaux noirs & blancs', 8, 19, 0, '2025-05-05 10:00:00'),

-- ═══════════════════════════════════════
-- BOUCLES D'OREILLES
-- ═══════════════════════════════════════
('Boucles Perles de Culture', 'boucles-perles-culture',
 'Boucles d''oreilles pendantes ornées de perles de culture de 10mm sur monture plaqué or avec zircon accent.',
 380.00, NULL, 'Plaqué or', 'Perles de culture', 12, 23, 1, '2025-01-25 10:00:00'),

('Puces Zircons Ronds', 'puces-zircons-ronds',
 'Paire de puces en argent 925 rhodié serties chacune d''un zircon rond brillant. Fermoirs poussettes sécurisées.',
 150.00, 190.00, 'Argent 925 rhodié', 'Zircons', 20, 21, 1, '2025-02-12 10:00:00'),

('Créoles Torsadées Or Rose', 'creoles-torsadees-or-rose',
 'Créoles de 30mm de diamètre en plaqué or rose au fini torsadé et poli miroir. Légères et confortables.',
 220.00, NULL, 'Plaqué or rose', NULL, 18, 22, 0, '2025-02-22 10:00:00'),

('Boucles Pendantes Émeraude', 'boucles-pendantes-emeraude',
 'Deux pierres vertes taille poire suspendues à des chaînes plaqué or blanc avec cristaux.',
 480.00, 580.00, 'Plaqué or blanc', 'Émeraudes synthétiques & Cristaux', 8, 23, 1, '2025-03-05 10:00:00'),

('Dormeuses Perles Baroques', 'dormeuses-perles-baroques',
 'Dormeuses en plaqué or avec perles d''eau douce baroques de forme irrégulière. Charme unique.',
 195.00, NULL, 'Plaqué or', 'Perles baroques', 14, 24, 0, '2025-03-15 10:00:00'),

('Puces Saphirs Bleus', 'puces-saphirs-bleus',
 'Paire de saphirs synthétiques bleus taille ronde montés sur argent 925 rhodié.',
 210.00, NULL, 'Argent 925 rhodié', 'Saphirs synthétiques', 12, 21, 0, '2025-03-28 10:00:00'),

('Créoles Pavées Cristaux', 'creoles-pavees-cristaux',
 'Créoles de 25mm pavées de cristaux étincelants sur argent 925 rhodié. Éclat panoramique.',
 350.00, 420.00, 'Argent 925 rhodié', 'Cristaux', 10, 22, 1, '2025-04-08 10:00:00'),

('Boucles Chandelier Cristal', 'boucles-chandelier-cristal',
 'Boucles pendantes style chandelier avec cascades de cristaux sur monture argent 925 rhodié.',
 280.00, 340.00, 'Argent 925 rhodié', 'Cristaux', 15, 23, 0, '2025-04-18 10:00:00'),

('Puces Trèfle Nacre', 'puces-trefle-nacre',
 'Puces en forme de trèfle à quatre feuilles en plaqué or avec nacre blanche. Symbole de chance.',
 175.00, NULL, 'Plaqué or', 'Nacre blanche', 16, 21, 0, '2025-04-28 10:00:00'),

('Boucles Gouttes Améthyste', 'boucles-gouttes-amethyste',
 'Améthystes synthétiques taille briolette pendues à des crochets en plaqué or rose. Violet envoûtant.',
 260.00, 320.00, 'Plaqué or rose', 'Améthystes synthétiques', 11, 23, 0, '2025-05-08 10:00:00'),

-- ═══════════════════════════════════════
-- MONTRES
-- ═══════════════════════════════════════
('Montre Dame Classique', 'montre-dame-classique',
 'Montre à quartz avec boîtier acier poli, cadran nacré et bracelet cuir véritable. Élégance quotidienne.',
 850.00, 1050.00, 'Acier & Cuir', NULL, 10, 5, 1, '2025-01-28 10:00:00'),

('Montre Automatique Or Rose', 'montre-automatique-or-rose',
 'Mouvement automatique, boîtier plaqué or rose 38mm, cadran squelette visible, bracelet cuir marron.',
 1450.00, NULL, 'Plaqué or rose & Cuir', NULL, 5, 5, 1, '2025-02-18 10:00:00'),

('Montre Acier Chronographe', 'montre-acier-chronographe',
 'Chronographe à quartz en acier brossé, cadran bleu nuit, bracelet acier maillons. Sportive et chic.',
 780.00, 950.00, 'Acier inoxydable', NULL, 8, 5, 0, '2025-03-08 10:00:00'),

('Montre Strass Luxe', 'montre-strass-luxe',
 'Montre plaqué or avec lunette sertie de strass, cadran guilloché, bracelet articulé.',
 1200.00, 1500.00, 'Plaqué or', 'Strass lunette', 4, 5, 1, '2025-03-28 10:00:00'),

('Montre Céramique Noire', 'montre-ceramique-noire',
 'Boîtier et bracelet en céramique noire. Cadran minimaliste, quartz, étanche 50m.',
 650.00, 800.00, 'Céramique & Acier', NULL, 9, 5, 0, '2025-04-15 10:00:00'),

('Montre Vintage Cuir', 'montre-vintage-cuir',
 'Montre ronde au design rétro, cadran crème, chiffres arabes, bracelet cuir cognac. Style années 50.',
 550.00, NULL, 'Acier & Cuir', NULL, 7, 5, 0, '2025-05-02 10:00:00'),

-- ═══════════════════════════════════════
-- PARURES
-- ═══════════════════════════════════════
('Parure Saphir Royal', 'parure-saphir-royal',
 'Ensemble collier, boucles d''oreilles et bague assortis sertis de saphirs synthétiques et cristaux sur plaqué or blanc.',
 950.00, 1200.00, 'Plaqué or blanc', 'Saphirs synthétiques & Cristaux', 6, 6, 1, '2025-02-01 10:00:00'),

('Parure Diamant Éternel', 'parure-diamant-eternel',
 'Collier, bracelet et boucles serties de zircons brillants sur argent 925 rhodié. Le summum de l''élégance accessible.',
 1350.00, 1600.00, 'Argent 925 rhodié', 'Zircons brillants', 4, 6, 1, '2025-03-01 10:00:00'),

('Parure Perles Nacrées', 'parure-perles-nacrees',
 'Collier, bracelet et boucles en perles nacrées avec fermoirs plaqué or. Raffinement intemporel.',
 780.00, NULL, 'Plaqué or', 'Perles nacrées', 7, 6, 0, '2025-03-20 10:00:00'),

('Parure Rubis Passion', 'parure-rubis-passion',
 'Collier, boucles et bague en pierres rouges et cristaux sur plaqué or jaune. Rouge intense et passionné.',
 890.00, 1100.00, 'Plaqué or', 'Rubis synthétiques & Cristaux', 5, 6, 1, '2025-04-10 10:00:00'),

('Parure Émeraude Impératrice', 'parure-emeraude-imperatrice',
 'Ensemble complet (collier, boucles, bague, bracelet) en pierres vertes et cristaux sur plaqué or blanc.',
 1450.00, NULL, 'Plaqué or blanc', 'Émeraudes synthétiques & Cristaux', 3, 6, 0, '2025-05-01 10:00:00'),

('Parure Or Rose & Cristaux', 'parure-or-rose-cristaux',
 'Collier, boucles et bague en cristaux roses sur plaqué or rose. Douceur et féminité.',
 680.00, 820.00, 'Plaqué or rose', 'Cristaux roses', 8, 6, 0, '2025-05-15 10:00:00'),

-- ═══════════════════════════════════════
-- BIJOUX HOMME
-- ═══════════════════════════════════════
('Chevalière Homme Or', 'chevaliere-homme-or',
 'Chevalière en plaqué or avec plateau ovale gravable. Design classique et viril.',
 420.00, NULL, 'Plaqué or', NULL, 10, 7, 1, '2025-02-05 10:00:00'),

('Gourmette Homme Argent', 'gourmette-homme-argent',
 'Gourmette en argent 925, maille gourmette 8mm, 21 cm. Plaque d''identité gravable.',
 380.00, 450.00, 'Argent 925', NULL, 12, 7, 0, '2025-02-25 10:00:00'),

('Bracelet Cuir & Acier Homme', 'bracelet-cuir-acier-homme',
 'Bracelet homme en cuir tressé noir avec fermoir acier inoxydable poli. Robuste et élégant.',
 150.00, NULL, 'Cuir & Acier', NULL, 25, 7, 0, '2025-03-15 10:00:00'),

('Chaîne Figaro Homme', 'chaine-figaro-homme',
 'Chaîne en plaqué or, maille Figaro 5mm, longueur 55 cm. Virile et raffinée.',
 320.00, 380.00, 'Plaqué or', NULL, 14, 7, 1, '2025-04-01 10:00:00'),

('Montre Homme Sport', 'montre-homme-sport',
 'Montre automatique, boîtier acier 42mm, lunette rotative, cadran noir, bracelet caoutchouc. Étanche 100m.',
 950.00, NULL, 'Acier & Caoutchouc', NULL, 6, 7, 1, '2025-04-20 10:00:00'),

('Boutons de Manchette Onyx', 'boutons-manchette-onyx',
 'Paire de boutons de manchette en acier inoxydable sertis d''onyx noir. Livrés dans un écrin.',
 220.00, NULL, 'Acier inoxydable', 'Onyx noir', 15, 7, 0, '2025-05-05 10:00:00'),

('Chevalière Noire Moderne', 'chevaliere-noire-moderne',
 'Chevalière en acier noir avec pierre d''onyx central. Style contemporain et masculin.',
 280.00, 340.00, 'Acier noir', 'Onyx noir', 10, 7, 0, '2025-05-20 10:00:00'),

('Pendentif Ancre Marine', 'pendentif-ancre-marine',
 'Pendentif ancre marine en acier inoxydable, détails bleu émail, sur chaîne 55 cm.',
 190.00, NULL, 'Acier inoxydable', NULL, 18, 7, 0, '2025-06-01 10:00:00'),

-- ═══════════════════════════════════════
-- BIJOUX FANTAISIE
-- ═══════════════════════════════════════
('Bague Ajustable Papillon', 'bague-ajustable-papillon',
 'Bague ajustable en laiton doré ornée d''un papillon en émail et cristaux. Légère et colorée.',
 59.00, 75.00, 'Laiton doré', 'Cristaux & Émail', 40, 8, 0, '2025-02-10 10:00:00'),

('Collier Chaîne Superposée', 'collier-chaine-superposee',
 'Set de 3 colliers superposables en acier doré : chaîne serpent 38 cm, maille plate 42 cm, pendentif lune 48 cm.',
 89.00, 110.00, 'Acier doré', 'Zircons', 35, 8, 0, '2025-02-20 10:00:00'),

('Bracelet Jonc Étoile', 'bracelet-jonc-ouvert-etoile',
 'Jonc ouvert en acier rosé avec étoiles en zircons aux extrémités. Ajustable.',
 55.00, NULL, 'Acier rosé', 'Zircons', 50, 8, 0, '2025-03-05 10:00:00'),

('Boucles Créoles Mini Strass', 'boucles-creoles-mini-strass',
 'Mini créoles de 15mm en acier doré pavées de strass. Résistantes à l''eau, hypoallergéniques.',
 49.00, 65.00, 'Acier doré', 'Strass', 45, 8, 0, '2025-03-18 10:00:00'),

('Bague Pierre de Lune', 'bague-pierre-de-lune',
 'Bague en argent 925 avec pierre de lune cabochon de 10mm. Reflets bleutés adularescents.',
 120.00, NULL, 'Argent 925', 'Pierre de lune', 20, 8, 0, '2025-04-01 10:00:00'),

('Collier Médaillon Photo', 'collier-medaillon-photo',
 'Médaillon rond ouvrant en acier doré pour y glisser une photo. Chaîne 45 cm + extension 5 cm.',
 75.00, 89.00, 'Acier doré', NULL, 30, 8, 0, '2025-04-15 10:00:00'),

('Set Boucles Dépareillées', 'set-boucles-depareillees',
 'Ensemble de 6 boucles d''oreilles dépareillées : étoile, lune, cœur, éclair, fleur et anneau en acier doré.',
 69.00, NULL, 'Acier doré', 'Zircons', 25, 8, 0, '2025-04-28 10:00:00'),

('Bracelet Multi-Tours Cuir', 'bracelet-multi-tours-cuir',
 'Bracelet femme multi-tours en cuir rose poudré avec fermoir magnétique acier rosé.',
 59.00, 75.00, 'Cuir & Acier rosé', NULL, 28, 8, 0, '2025-05-10 10:00:00');


-- ============================================
-- 4. IMAGES PRODUITS
-- ============================================

INSERT INTO product_images (product_id, image_path, is_primary) VALUES
-- Bagues
(1,  'uploads/products/bague-solitaire-eternite-1.jpg', 1),
(1,  'uploads/products/bague-solitaire-eternite-2.jpg', 0),
(2,  'uploads/products/bague-alliance-pavee-1.jpg', 1),
(3,  'uploads/products/bague-trilogie-1.jpg', 1),
(3,  'uploads/products/bague-trilogie-2.jpg', 0),
(4,  'uploads/products/bague-marguerite-saphir-1.jpg', 1),
(4,  'uploads/products/bague-marguerite-saphir-2.jpg', 0),
(5,  'uploads/products/bague-toi-et-moi-1.jpg', 1),
(5,  'uploads/products/bague-toi-et-moi-2.jpg', 0),
(6,  'uploads/products/bague-chevaliere-onyx-1.jpg', 1),
(7,  'uploads/products/bague-emeraude-royale-1.jpg', 1),
(7,  'uploads/products/bague-emeraude-royale-2.jpg', 0),
(8,  'uploads/products/alliance-ruban-torsade-1.jpg', 1),
(9,  'uploads/products/bague-cocktail-tourmaline-1.jpg', 1),
(10, 'uploads/products/bague-solitaire-poire-1.jpg', 1),
(11, 'uploads/products/bague-serpent-boheme-1.jpg', 1),
-- Colliers
(12, 'uploads/products/collier-riviere-brillante-1.jpg', 1),
(12, 'uploads/products/collier-riviere-brillante-2.jpg', 0),
(13, 'uploads/products/collier-pendentif-emeraude-1.jpg', 1),
(14, 'uploads/products/sautoir-perles-nacrees-1.jpg', 1),
(14, 'uploads/products/sautoir-perles-nacrees-2.jpg', 0),
(15, 'uploads/products/collier-ras-de-cou-strass-1.jpg', 1),
(16, 'uploads/products/pendentif-coeur-rubis-1.jpg', 1),
(17, 'uploads/products/chaine-maille-figaro-1.jpg', 1),
(18, 'uploads/products/collier-plastron-perles-1.jpg', 1),
(18, 'uploads/products/collier-plastron-perles-2.jpg', 0),
(19, 'uploads/products/pendentif-croix-zircons-1.jpg', 1),
(20, 'uploads/products/sautoir-multi-rangs-1.jpg', 1),
(21, 'uploads/products/collier-goutte-tanzanite-1.jpg', 1),
-- Bracelets
(22, 'uploads/products/bracelet-jonc-torsade-1.jpg', 1),
(22, 'uploads/products/bracelet-jonc-torsade-2.jpg', 0),
(23, 'uploads/products/bracelet-tennis-zircons-1.jpg', 1),
(23, 'uploads/products/bracelet-tennis-zircons-2.jpg', 0),
(24, 'uploads/products/gourmette-maille-or-1.jpg', 1),
(25, 'uploads/products/manchette-art-deco-1.jpg', 1),
(25, 'uploads/products/manchette-art-deco-2.jpg', 0),
(26, 'uploads/products/bracelet-chaine-forcat-1.jpg', 1),
(27, 'uploads/products/bracelet-tennis-saphirs-1.jpg', 1),
(28, 'uploads/products/jonc-clou-moderne-1.jpg', 1),
(28, 'uploads/products/jonc-clou-moderne-2.jpg', 0),
(29, 'uploads/products/bracelet-perles-eau-douce-1.jpg', 1),
(30, 'uploads/products/manchette-noire-cristaux-1.jpg', 1),
-- Boucles d'oreilles
(31, 'uploads/products/boucles-perles-culture-1.jpg', 1),
(31, 'uploads/products/boucles-perles-culture-2.jpg', 0),
(32, 'uploads/products/puces-zircons-ronds-1.jpg', 1),
(33, 'uploads/products/creoles-torsadees-or-rose-1.jpg', 1),
(34, 'uploads/products/boucles-pendantes-emeraude-1.jpg', 1),
(34, 'uploads/products/boucles-pendantes-emeraude-2.jpg', 0),
(35, 'uploads/products/dormeuses-perles-baroques-1.jpg', 1),
(36, 'uploads/products/puces-saphirs-bleus-1.jpg', 1),
(37, 'uploads/products/creoles-pavees-cristaux-1.jpg', 1),
(37, 'uploads/products/creoles-pavees-cristaux-2.jpg', 0),
(38, 'uploads/products/boucles-chandelier-cristal-1.jpg', 1),
(39, 'uploads/products/puces-trefle-nacre-1.jpg', 1),
(40, 'uploads/products/boucles-gouttes-amethyste-1.jpg', 1),
-- Montres
(41, 'uploads/products/montre-dame-classique-1.jpg', 1),
(41, 'uploads/products/montre-dame-classique-2.jpg', 0),
(42, 'uploads/products/montre-automatique-or-rose-1.jpg', 1),
(42, 'uploads/products/montre-automatique-or-rose-2.jpg', 0),
(43, 'uploads/products/montre-acier-chronographe-1.jpg', 1),
(44, 'uploads/products/montre-strass-luxe-1.jpg', 1),
(44, 'uploads/products/montre-strass-luxe-2.jpg', 0),
(45, 'uploads/products/montre-ceramique-noire-1.jpg', 1),
(46, 'uploads/products/montre-vintage-cuir-1.jpg', 1),
-- Parures
(47, 'uploads/products/parure-saphir-royal-1.jpg', 1),
(47, 'uploads/products/parure-saphir-royal-2.jpg', 0),
(48, 'uploads/products/parure-diamant-eternel-1.jpg', 1),
(48, 'uploads/products/parure-diamant-eternel-2.jpg', 0),
(49, 'uploads/products/parure-perles-nacrees-1.jpg', 1),
(50, 'uploads/products/parure-rubis-passion-1.jpg', 1),
(50, 'uploads/products/parure-rubis-passion-2.jpg', 0),
(51, 'uploads/products/parure-emeraude-imperatrice-1.jpg', 1),
(52, 'uploads/products/parure-or-rose-cristaux-1.jpg', 1),
-- Bijoux Homme
(53, 'uploads/products/chevaliere-homme-or-1.jpg', 1),
(53, 'uploads/products/chevaliere-homme-or-2.jpg', 0),
(54, 'uploads/products/gourmette-homme-argent-1.jpg', 1),
(55, 'uploads/products/bracelet-cuir-acier-homme-1.jpg', 1),
(56, 'uploads/products/chaine-figaro-homme-1.jpg', 1),
(57, 'uploads/products/montre-homme-sport-1.jpg', 1),
(57, 'uploads/products/montre-homme-sport-2.jpg', 0),
(58, 'uploads/products/boutons-manchette-onyx-1.jpg', 1),
(59, 'uploads/products/chevaliere-noire-moderne-1.jpg', 1),
(60, 'uploads/products/pendentif-ancre-marine-1.jpg', 1),
-- Bijoux Fantaisie
(61, 'uploads/products/bague-papillon-1.jpg', 1),
(62, 'uploads/products/collier-chaine-superposee-1.jpg', 1),
(63, 'uploads/products/bracelet-jonc-etoile-1.jpg', 1),
(64, 'uploads/products/boucles-creoles-strass-1.jpg', 1),
(65, 'uploads/products/bague-pierre-de-lune-1.jpg', 1),
(66, 'uploads/products/collier-medaillon-photo-1.jpg', 1),
(67, 'uploads/products/set-boucles-depareillees-1.jpg', 1),
(68, 'uploads/products/bracelet-multi-tours-cuir-1.jpg', 1);


-- ============================================
-- 5. COMMANDES — Historique réaliste (MAD)
-- ============================================

-- Commande 1 : Fatima Zahra — livrée
INSERT INTO orders (user_id, total, shipping_cost, status, shipping_address, shipping_city, shipping_postal_code, tracking_number, created_at) VALUES
(2, 4750.00, 0.00, 'livre', '45 Rue des FAR', 'Casablanca', '20000', 'MA20250301001', '2025-03-01 14:30:00');
INSERT INTO order_items (order_id, product_id, quantity, unit_price) VALUES
(1, 1, 1, 2800.00),
(1, 2, 1, 1950.00);

-- Commande 2 : Khadija Bennani — expédiée
INSERT INTO orders (user_id, total, shipping_cost, status, shipping_address, shipping_city, shipping_postal_code, tracking_number, created_at) VALUES
(3, 920.00, 30.00, 'expedie', '8 Avenue Hassan II', 'Rabat', '10000', 'MA20250410002', '2025-04-10 11:00:00');
INSERT INTO order_items (order_id, product_id, quantity, unit_price) VALUES
(2, 12, 1, 890.00);

-- Commande 3 : Salma Tazi — en préparation
INSERT INTO orders (user_id, total, shipping_cost, status, shipping_address, shipping_city, shipping_postal_code, created_at) VALUES
(4, 1630.00, 30.00, 'en_preparation', '22 Derb Dabachi, Médina', 'Marrakech', '40000', '2025-05-15 09:45:00');
INSERT INTO order_items (order_id, product_id, quantity, unit_price) VALUES
(3, 32, 1, 150.00),
(3, 22, 1, 1450.00);

-- Commande 4 : Houda Alaoui — en attente
INSERT INTO orders (user_id, total, shipping_cost, status, shipping_address, shipping_city, shipping_postal_code, created_at) VALUES
(5, 950.00, 0.00, 'en_attente', '15 Boulevard Zerktouni', 'Casablanca', '20100', '2025-06-01 16:20:00');
INSERT INTO order_items (order_id, product_id, quantity, unit_price) VALUES
(4, 47, 1, 950.00);

-- Commande 5 : Nadia Chraibi — livrée
INSERT INTO orders (user_id, total, shipping_cost, status, shipping_address, shipping_city, shipping_postal_code, tracking_number, created_at) VALUES
(6, 645.00, 30.00, 'livre', '3 Place Bab Boujloud', 'Fès', '30000', 'MA20250405005', '2025-04-05 10:15:00');
INSERT INTO order_items (order_id, product_id, quantity, unit_price) VALUES
(5, 33, 1, 220.00),
(5, 39, 1, 175.00),
(5, 20, 1, 195.00);

-- Commande 6 : Imane Berrada — livrée
INSERT INTO orders (user_id, total, shipping_cost, status, shipping_address, shipping_city, shipping_postal_code, tracking_number, created_at) VALUES
(7, 2400.00, 0.00, 'livre', '27 Avenue Mohammed VI', 'Tanger', '90000', 'MA20250318006', '2025-03-18 13:00:00');
INSERT INTO order_items (order_id, product_id, quantity, unit_price) VALUES
(6, 5, 1, 2400.00);

-- Commande 7 : Sara Fassi Fihri — expédiée
INSERT INTO orders (user_id, total, shipping_cost, status, shipping_address, shipping_city, shipping_postal_code, tracking_number, created_at) VALUES
(8, 673.00, 30.00, 'expedie', '10 Boulevard du 20 Août', 'Agadir', '80000', 'MA20250520007', '2025-05-20 15:30:00');
INSERT INTO order_items (order_id, product_id, quantity, unit_price) VALUES
(7, 34, 1, 480.00),
(7, 61, 1, 59.00),
(7, 63, 1, 55.00),
(7, 64, 1, 49.00);

-- Commande 8 : Amina Kettani — annulée
INSERT INTO orders (user_id, total, shipping_cost, status, shipping_address, shipping_city, shipping_postal_code, notes, created_at) VALUES
(9, 1350.00, 0.00, 'annule', '5 Rue Allal Ben Abdellah', 'Meknès', '50000', 'Annulée par la cliente', '2025-04-25 17:00:00');
INSERT INTO order_items (order_id, product_id, quantity, unit_price) VALUES
(8, 48, 1, 1350.00);

-- Commande 9 : Yasmine Idrissi — livrée
INSERT INTO orders (user_id, total, shipping_cost, status, shipping_address, shipping_city, shipping_postal_code, tracking_number, created_at) VALUES
(10, 1480.00, 30.00, 'livre', '18 Boulevard Anfa', 'Casablanca', '20000', 'MA20250502009', '2025-05-02 11:30:00');
INSERT INTO order_items (order_id, product_id, quantity, unit_price) VALUES
(9, 42, 1, 1450.00);

-- Commande 10 : Rim Bensouda — en attente
INSERT INTO orders (user_id, total, shipping_cost, status, shipping_address, shipping_city, shipping_postal_code, created_at) VALUES
(11, 450.00, 30.00, 'en_attente', '33 Avenue de la Liberté', 'Kénitra', '14000', '2025-06-10 10:00:00');
INSERT INTO order_items (order_id, product_id, quantity, unit_price) VALUES
(10, 53, 1, 420.00);

-- Commande 11 : Zineb Lahlou — en préparation
INSERT INTO orders (user_id, total, shipping_cost, status, shipping_address, shipping_city, shipping_postal_code, created_at) VALUES
(12, 410.00, 30.00, 'en_preparation', '7 Rue de Fès', 'Oujda', '60000', '2025-06-15 14:00:00');
INSERT INTO order_items (order_id, product_id, quantity, unit_price) VALUES
(11, 31, 1, 380.00);

-- Commande 12 : Fatima Zahra (2e commande) — livrée
INSERT INTO orders (user_id, total, shipping_cost, status, shipping_address, shipping_city, shipping_postal_code, tracking_number, created_at) VALUES
(2, 680.00, 0.00, 'livre', '45 Rue des FAR', 'Casablanca', '20000', 'MA20250508012', '2025-05-08 09:00:00');
INSERT INTO order_items (order_id, product_id, quantity, unit_price) VALUES
(12, 52, 1, 680.00);

-- Commande 13 : Khadija Bennani (2e commande) — livrée
INSERT INTO orders (user_id, total, shipping_cost, status, shipping_address, shipping_city, shipping_postal_code, tracking_number, created_at) VALUES
(3, 589.00, 30.00, 'livre', '8 Avenue Hassan II', 'Rabat', '10000', 'MA20250525013', '2025-05-25 12:15:00');
INSERT INTO order_items (order_id, product_id, quantity, unit_price) VALUES
(13, 38, 1, 280.00),
(13, 62, 1, 89.00),
(13, 33, 1, 220.00);

-- Commande 14 : Nadia Chraibi (2e commande) — expédiée
INSERT INTO orders (user_id, total, shipping_cost, status, shipping_address, shipping_city, shipping_postal_code, tracking_number, created_at) VALUES
(6, 890.00, 0.00, 'expedie', '3 Place Bab Boujloud', 'Fès', '30000', 'MA20250605014', '2025-06-05 16:45:00');
INSERT INTO order_items (order_id, product_id, quantity, unit_price) VALUES
(14, 50, 1, 890.00);


-- ============================================
-- 6. LISTES DE SOUHAITS
-- ============================================

INSERT INTO wishlist (user_id, product_id, created_at) VALUES
(2, 48, '2025-03-15 10:00:00'),
(2, 44, '2025-04-01 14:30:00'),
(2, 7, '2025-04-20 11:00:00'),
(3, 50, '2025-04-12 09:45:00'),
(3, 15, '2025-04-18 16:20:00'),
(3, 37, '2025-05-01 13:00:00'),
(4, 5, '2025-05-10 10:30:00'),
(4, 47, '2025-05-15 15:00:00'),
(4, 23, '2025-05-20 11:45:00'),
(5, 42, '2025-06-01 09:00:00'),
(5, 28, '2025-06-05 14:15:00'),
(6, 48, '2025-04-20 10:00:00'),
(6, 21, '2025-04-25 12:30:00'),
(7, 3, '2025-05-15 16:00:00'),
(7, 34, '2025-05-20 11:00:00'),
(8, 44, '2025-05-28 09:30:00'),
(8, 52, '2025-06-02 14:00:00'),
(8, 14, '2025-06-08 10:15:00'),
(9, 7, '2025-06-10 11:30:00'),
(9, 25, '2025-06-12 15:45:00'),
(10, 48, '2025-06-18 09:00:00'),
(10, 5, '2025-06-20 13:30:00'),
(11, 37, '2025-07-01 10:00:00'),
(11, 14, '2025-07-04 14:00:00'),
(12, 44, '2025-07-10 11:00:00'),
(12, 21, '2025-07-15 16:30:00'),
(12, 34, '2025-07-18 09:45:00');


-- ============================================
-- 7. PANIERS EN COURS
-- ============================================

INSERT INTO cart_items (user_id, product_id, quantity, created_at) VALUES
(4, 37, 1, '2025-06-18 10:00:00'),
(4, 40, 1, '2025-06-18 10:05:00'),
(5, 14, 1, '2025-06-19 14:30:00'),
(8, 62, 2, '2025-06-20 11:00:00'),
(8, 68, 1, '2025-06-20 11:05:00'),
(10, 3, 1, '2025-06-22 09:00:00'),
(11, 55, 1, '2025-07-05 15:00:00'),
(11, 66, 1, '2025-07-05 15:10:00'),
(12, 9, 1, '2025-07-20 10:00:00');
