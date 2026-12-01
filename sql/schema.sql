CREATE DATABASE IF NOT EXISTS webshop3dprint CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE webshop3dprint;

CREATE TABLE IF NOT EXISTS products (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(255)   NOT NULL,
    description TEXT,
    price       DECIMAL(10, 2) NOT NULL,
    image       VARCHAR(255),
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
