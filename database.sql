-- ===================================================
-- BASE DE DONNÉES : monshop_db
-- Site e-commerce MonShop
-- ===================================================

CREATE DATABASE IF NOT EXISTS monshop_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE monshop_db;

-- TABLE COMMANDES
CREATE TABLE IF NOT EXISTS commandes (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    client_nom      VARCHAR(100) DEFAULT 'Client WhatsApp',
    client_tel      VARCHAR(20)  DEFAULT '',
    mode_paiement   ENUM('Orange Money', 'MTN MoMo') NOT NULL,
    total           DECIMAL(10,0) NOT NULL,
    statut          ENUM('en_attente','payee','en_cours','livree','annulee') DEFAULT 'en_attente',
    notes           TEXT,
    created_at      DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at      DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- TABLE ARTICLES DE COMMANDE
CREATE TABLE IF NOT EXISTS commande_articles (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    commande_id     INT NOT NULL,
    produit_id      INT NOT NULL,
    produit_nom     VARCHAR(150) NOT NULL,
    prix_unitaire   DECIMAL(10,0) NOT NULL,
    quantite        INT DEFAULT 1,
    FOREIGN KEY (commande_id) REFERENCES commandes(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- TABLE PRODUITS (optionnel si vous gérez via DB)
CREATE TABLE IF NOT EXISTS produits (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    nom         VARCHAR(150) NOT NULL,
    categorie   ENUM('mode','tech','maison','beaute') NOT NULL,
    prix        DECIMAL(10,0) NOT NULL,
    description TEXT,
    emoji       VARCHAR(10) DEFAULT '🛍️',
    stock       INT DEFAULT 0,
    actif       TINYINT(1) DEFAULT 1,
    created_at  DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- DONNÉES EXEMPLES PRODUITS
INSERT INTO produits (nom, categorie, prix, description, emoji, stock) VALUES
('Robe Élégante',     'mode',   15000, 'Robe longue en tissu premium, parfaite pour les grandes occasions.', '👗', 10),
('Sac à Main',        'mode',    8500, 'Sac à main en cuir synthétique, élégant et résistant.',             '👜', 15),
('Smartphone Pro',    'tech',   85000, 'Téléphone dernière génération, caméra 108MP, batterie 5000mAh.',    '📱',  5),
('Casque Bluetooth',  'tech',   22000, 'Casque sans fil avec réduction de bruit active, 30h autonomie.',    '🎧',  8),
('Lampe Déco LED',    'maison',  7500, 'Lampe de chevet moderne avec 16 couleurs personnalisables.',        '💡', 20),
('Parfum Femme',      'beaute', 18000, 'Eau de parfum floral, longue tenue 24h, flacon 100ml.',             '🌸', 12);

-- INDEX UTILES
CREATE INDEX idx_commandes_statut   ON commandes (statut);
CREATE INDEX idx_commandes_created  ON commandes (created_at);
CREATE INDEX idx_articles_commande  ON commande_articles (commande_id);
