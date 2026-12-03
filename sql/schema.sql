-- Databaseschema voor de Vormlab-webshop.
-- Installeren: php bin/setup.php  (maakt de tabellen en vult de producten)
-- Of handmatig importeren via phpMyAdmin / TablePlus.

CREATE DATABASE IF NOT EXISTS webshop3dprint CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE webshop3dprint;

CREATE TABLE IF NOT EXISTS products (
    id                INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    slug              VARCHAR(120)   NOT NULL UNIQUE,
    name              VARCHAR(160)   NOT NULL,
    category          VARCHAR(40)    NOT NULL,
    price             DECIMAL(10, 2) NOT NULL,
    short_description VARCHAR(255)   NOT NULL,
    description       TEXT           NOT NULL,
    material          VARCHAR(40)    NOT NULL,
    dimensions        VARCHAR(80)    NOT NULL,
    weight            VARCHAR(40)    NOT NULL,
    shape             VARCHAR(20)    NOT NULL DEFAULT 'cube',
    popular           INT            NOT NULL DEFAULT 100,
    stock             INT UNSIGNED   NOT NULL DEFAULT 0,
    active            TINYINT(1)     NOT NULL DEFAULT 1,
    created_at        TIMESTAMP      NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_products_category (category)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS product_colors (
    id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    product_id INT UNSIGNED NOT NULL,
    name       VARCHAR(40)  NOT NULL,
    hex        CHAR(7)      NOT NULL,
    sort_order INT          NOT NULL DEFAULT 0,
    UNIQUE KEY uq_product_color (product_id, name),
    CONSTRAINT fk_colors_product FOREIGN KEY (product_id) REFERENCES products (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS users (
    id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    email         VARCHAR(150) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    first_name    VARCHAR(100) NOT NULL,
    last_name     VARCHAR(100) NOT NULL,
    phone         VARCHAR(20)  NULL,
    street        VARCHAR(120) NULL,
    house_number  VARCHAR(12)  NULL,
    postcode      VARCHAR(7)   NULL,
    city          VARCHAR(80)  NULL,
    created_at    TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS orders (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    order_number    VARCHAR(20)    NULL UNIQUE,
    user_id         INT UNSIGNED   NULL,
    status          ENUM('in_behandeling', 'betaald', 'verzonden', 'afgerond', 'geannuleerd') NOT NULL DEFAULT 'in_behandeling',
    email           VARCHAR(150)   NOT NULL,
    first_name      VARCHAR(100)   NOT NULL,
    last_name       VARCHAR(100)   NOT NULL,
    phone           VARCHAR(20)    NULL,
    street          VARCHAR(120)   NULL,
    house_number    VARCHAR(12)    NULL,
    postcode        VARCHAR(7)     NULL,
    city            VARCHAR(80)    NULL,
    shipping_method VARCHAR(20)    NOT NULL,
    payment_method  VARCHAR(20)    NOT NULL,
    notes           TEXT           NULL,
    subtotal        DECIMAL(10, 2) NOT NULL,
    shipping_cost   DECIMAL(10, 2) NOT NULL,
    total           DECIMAL(10, 2) NOT NULL,
    created_at      TIMESTAMP      NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_orders_user (user_id),
    CONSTRAINT fk_orders_user FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS order_items (
    id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    order_id     INT UNSIGNED   NOT NULL,
    product_id   INT UNSIGNED   NULL,
    product_name VARCHAR(160)   NOT NULL,
    product_slug VARCHAR(120)   NOT NULL,
    color        VARCHAR(40)    NOT NULL,
    unit_price   DECIMAL(10, 2) NOT NULL,
    quantity     INT UNSIGNED   NOT NULL,
    line_total   DECIMAL(10, 2) NOT NULL,
    CONSTRAINT fk_items_order FOREIGN KEY (order_id) REFERENCES orders (id) ON DELETE CASCADE,
    CONSTRAINT fk_items_product FOREIGN KEY (product_id) REFERENCES products (id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
