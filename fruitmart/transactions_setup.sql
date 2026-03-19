-- ================================================
-- ADD TO fruitmart_db  –  Transactions Module
-- Run this after database.sql is already imported
-- ================================================

USE fruitmart_db;

-- ------------------------------------------------
-- TRANSACTIONS TABLE
-- ------------------------------------------------
CREATE TABLE IF NOT EXISTS transactions (
    txn_id          VARCHAR(30)   NOT NULL PRIMARY KEY,
    order_id        VARCHAR(20)   NOT NULL,
    customer_id     VARCHAR(20)   NOT NULL,
    txn_date        DATE          NOT NULL,
    amount          DECIMAL(10,2) NOT NULL,
    payment_method  ENUM('Cash','Mobile Money','Bank Transfer','Card','Cheque') NOT NULL,
    payment_ref     VARCHAR(100)  DEFAULT NULL,
    status          ENUM('Completed','Pending','Failed','Refunded') NOT NULL DEFAULT 'Completed',
    notes           TEXT          DEFAULT NULL,
    created_at      TIMESTAMP     DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_txn_order
        FOREIGN KEY (order_id)     REFERENCES orders(order_id)    ON DELETE CASCADE,
    CONSTRAINT fk_txn_customer
        FOREIGN KEY (customer_id)  REFERENCES customers(customer_id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ------------------------------------------------
-- Add balance-tracking column to orders
-- ------------------------------------------------
ALTER TABLE orders
    ADD COLUMN IF NOT EXISTS amount_paid   DECIMAL(10,2) NOT NULL DEFAULT 0.00
        AFTER order_amount,
    ADD COLUMN IF NOT EXISTS balance_due   DECIMAL(10,2) NOT NULL DEFAULT 0.00
        AFTER amount_paid,
    ADD COLUMN IF NOT EXISTS payment_status ENUM('Unpaid','Partial','Paid')
        NOT NULL DEFAULT 'Unpaid'
        AFTER balance_due;

-- Sync existing orders balance
UPDATE orders SET balance_due = order_amount WHERE balance_due = 0;
