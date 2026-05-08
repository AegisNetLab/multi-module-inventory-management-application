-- init.sql -- Nexus intranet rendszer SQL séma

-- 1. Felhasználók tábla (egyszerű, bővíthető)
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    email VARCHAR(100),
    role VARCHAR(20) DEFAULT 'user',  -- 'user', 'admin'
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 2. Alapanyagok (materials)
CREATE TABLE materials (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_code VARCHAR(20) NOT NULL UNIQUE,
    product_name VARCHAR(100) NOT NULL,
    description VARCHAR(255),
    stock DECIMAL(12,3) DEFAULT 0,
    warehouse_location VARCHAR(20),
    unit VARCHAR(20),
    unit_value VARCHAR(20),
    qr_unit_pack VARCHAR(20),
    product_group VARCHAR(50),
    purchase_price DECIMAL(12,2),        -- Beszerzési ár
    purchase_time INT,                   -- Beszerzési idő (munkanap)
    supplier VARCHAR(100),               -- Beszállító neve
    is_active BOOLEAN DEFAULT 1,         -- 1=aktív, 0=inaktív
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 3. Késztermékek (products)
CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_code VARCHAR(20) NOT NULL UNIQUE,
    product_name VARCHAR(100) NOT NULL,
    product_type VARCHAR(50),
    primary_type VARCHAR(50),
    shape VARCHAR(50),
    device VARCHAR(50),
    accuracy VARCHAR(50),
    frequency VARCHAR(50),
    primary_value VARCHAR(50),
    secondary_value VARCHAR(50),
    extension VARCHAR(50),
    isolation_level VARCHAR(50),
    cable_length VARCHAR(50),
    cable_type VARCHAR(50),
    connection_type VARCHAR(50),
    burden VARCHAR(50),
    additional_info VARCHAR(255),
    stock DECIMAL(12,3) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 4. Késztermék specifikációk (opcionális, ha szeretnéd)
CREATE TABLE product_specifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT NOT NULL,
    name VARCHAR(100) NOT NULL,
    value VARCHAR(200),
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- 5. Darabjegyzék (BOM) -- verziózható
CREATE TABLE boms (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT NOT NULL,
    material_id INT NOT NULL,
    quantity DECIMAL(12,3) NOT NULL,
    unit VARCHAR(20),
    version VARCHAR(40) DEFAULT 'standard',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    FOREIGN KEY (material_id) REFERENCES materials(id),
    UNIQUE KEY uniq_bom (product_id, material_id, version)
);

-- 6. Rendelések (orders) -- alap szerkezet, bővíthető
CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    beleg VARCHAR(20),
    pos VARCHAR(10),
    artikel VARCHAR(50),
    bezeichnung_artikel VARCHAR(255),
    menge INT,
    liefermenge INT,
    versendet INT,
    verpackt INT,
    in_produktion INT,
    offen INT,
    liefertermin DATE,
    verwendung VARCHAR(50),
    kommentar VARCHAR(50)
);


-- 7. Egyedi indexek, gyors keresés miatt
CREATE INDEX idx_materials_supplier ON materials (supplier);
CREATE INDEX idx_materials_active ON materials (is_active);
CREATE INDEX idx_boms_version ON boms (product_id, version);

