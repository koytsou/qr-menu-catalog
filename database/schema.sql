-- Database schema for the QR Menu Catalog (MySQL / MariaDB)
-- Create the database, run this script, then add an admin user (see README).

CREATE TABLE categories (
    id        INT AUTO_INCREMENT PRIMARY KEY,
    name_gr   VARCHAR(100) NOT NULL,
    name_en   VARCHAR(100) NOT NULL
) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

CREATE TABLE menu_items (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    category_id     INT NOT NULL,
    name_gr         VARCHAR(150) NOT NULL,
    name_en         VARCHAR(150) NOT NULL,
    description_gr  TEXT,
    description_en  TEXT,
    price           DECIMAL(6,2) NOT NULL,
    is_vegetarian   TINYINT(1) NOT NULL DEFAULT 0,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

CREATE TABLE winelist (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    category_gr  VARCHAR(100) NOT NULL,
    category_en  VARCHAR(100) NOT NULL
) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

CREATE TABLE wines (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    winelist_id     INT NOT NULL,
    name_gr         VARCHAR(150) NOT NULL,
    name_en         VARCHAR(150) NOT NULL,
    description_gr  TEXT,
    description_en  TEXT,
    price           DECIMAL(6,2) NOT NULL,
    FOREIGN KEY (winelist_id) REFERENCES winelist(id) ON DELETE CASCADE
) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

CREATE TABLE admins (
    id        INT AUTO_INCREMENT PRIMARY KEY,
    username  VARCHAR(50) NOT NULL UNIQUE,
    password  VARCHAR(255) NOT NULL  -- password_hash() output
) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
