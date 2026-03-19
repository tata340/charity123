-- ================================================
-- FruitMart Ltd - Fruit E-Commerce Database
-- Run this file first in phpMyAdmin or MySQL CLI
-- ================================================

CREATE DATABASE IF NOT EXISTS fruitmart_db
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE fruitmart_db;

-- ------------------------------------------------
-- CUSTOMERS TABLE
-- ------------------------------------------------
CREATE TABLE IF NOT EXISTS customers (
    customer_id     VARCHAR(20)  NOT NULL PRIMARY KEY,
    full_name       VARCHAR(100) NOT NULL,
    phone           VARCHAR(20)  NOT NULL,
    email           VARCHAR(100) NOT NULL UNIQUE,
    address         TEXT         NOT NULL,
    reg_date        DATE         NOT NULL,
    customer_type   ENUM('Retail','Wholesale','VIP','Corporate') NOT NULL,
    created_at      TIMESTAMP    DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ------------------------------------------------
-- PRODUCTS TABLE
-- ------------------------------------------------
CREATE TABLE IF NOT EXISTS products (
    product_id      INT          NOT NULL AUTO_INCREMENT PRIMARY KEY,
    product_code    VARCHAR(20)  NOT NULL UNIQUE,
    product_name    VARCHAR(100) NOT NULL,
    category        VARCHAR(50)  NOT NULL,
    unit            VARCHAR(20)  NOT NULL DEFAULT 'kg',
    price           DECIMAL(10,2) NOT NULL,
    stock_qty       DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    description     TEXT,
    is_active       TINYINT(1)   DEFAULT 1,
    created_at      TIMESTAMP    DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ------------------------------------------------
-- ORDERS TABLE
-- ------------------------------------------------
CREATE TABLE IF NOT EXISTS orders (
    order_id        VARCHAR(20)  NOT NULL PRIMARY KEY,
    customer_id     VARCHAR(20)  NOT NULL,
    order_date      DATE         NOT NULL,
    order_amount    DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    status          ENUM('Pending','Confirmed','Processing','Shipped','Delivered','Cancelled')
                                 NOT NULL DEFAULT 'Pending',
    notes           TEXT,
    created_at      TIMESTAMP    DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_orders_customer
        FOREIGN KEY (customer_id) REFERENCES customers(customer_id)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

-- ------------------------------------------------
-- ORDER ITEMS TABLE
-- ------------------------------------------------
CREATE TABLE IF NOT EXISTS order_items (
    item_id         INT          NOT NULL AUTO_INCREMENT PRIMARY KEY,
    order_id        VARCHAR(20)  NOT NULL,
    product_id      INT          NOT NULL,
    qty             DECIMAL(10,2) NOT NULL,
    unit_price      DECIMAL(10,2) NOT NULL,
    subtotal        DECIMAL(10,2) NOT NULL,
    CONSTRAINT fk_items_order
        FOREIGN KEY (order_id) REFERENCES orders(order_id)
        ON DELETE CASCADE,
    CONSTRAINT fk_items_product
        FOREIGN KEY (product_id) REFERENCES products(product_id)
) ENGINE=InnoDB;

-- ------------------------------------------------
-- SEED: FRUIT PRODUCTS
-- ------------------------------------------------
INSERT INTO products (product_code, product_name, category, unit, price, stock_qty, description) VALUES
('FRT-001', 'Alphonso Mango',    'Tropical',  'kg',    4500.00, 200.00, 'Premium sweet mango, king of fruits'),
('FRT-002', 'Watermelon',        'Melons',    'kg',     800.00, 350.00, 'Juicy red flesh, perfect for summer'),
('FRT-003', 'Strawberry',        'Berries',   'punnet', 6500.00,  60.00, 'Fresh red berries, ideal for desserts'),
('FRT-004', 'Avocado',           'Tropical',  'kg',    3200.00, 120.00, 'Creamy & nutritious, great for salads'),
('FRT-005', 'Pineapple',         'Tropical',  'kg',    1200.00, 280.00, 'Tangy-sweet, rich in enzymes'),
('FRT-006', 'Passion Fruit',     'Exotic',    'kg',    5500.00,  45.00, 'Intensely aromatic tropical flavour'),
('FRT-007', 'Banana (Cavendish)','Tropical',  'bunch',  600.00, 500.00, 'Ripe energy-packed snack'),
('FRT-008', 'Navel Orange',      'Citrus',    'kg',    1500.00, 300.00, 'Seedless, vitamin C powerhouse'),
('FRT-009', 'Papaya',            'Tropical',  'kg',    1000.00, 180.00, 'Smooth, digestive-friendly fruit'),
('FRT-010', 'Lemon',             'Citrus',    'kg',    2000.00, 150.00, 'Zesty for cooking and fresh drinks'),
('FRT-011', 'Guava',             'Tropical',  'kg',    1800.00,  90.00, 'Sweet pink flesh, high in vitamin C'),
('FRT-012', 'Dragon Fruit',      'Exotic',    'kg',    8000.00,  30.00, 'Stunning superfruit with mild flavour');
