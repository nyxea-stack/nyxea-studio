-- Schéma initial pour la nouvelle application d’impression 3D
-- Base de données : oasys_db (voir docker-compose.yml)

USE nyxea_db;

-- 1) Utilisateurs
CREATE TABLE IF NOT EXISTS users (
  id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  email           VARCHAR(190) NOT NULL UNIQUE,
  password_hash   VARCHAR(255) NOT NULL,
  role            ENUM('client', 'admin') NOT NULL DEFAULT 'client',
  name            VARCHAR(150) NULL,
  address         VARCHAR(255) NULL,
  material_preferences TEXT NULL,
  created_at      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2) Matériaux
CREATE TABLE IF NOT EXISTS materials (
  id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name            VARCHAR(100) NOT NULL,
  color           VARCHAR(50) NULL,
  price_per_gram  DECIMAL(10,4) NOT NULL,
  density         DECIMAL(10,4) NULL,
  is_active       TINYINT(1) NOT NULL DEFAULT 1,
  created_at      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3) Projets d’impression
CREATE TABLE IF NOT EXISTS projects (
  id                  BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id             BIGINT UNSIGNED NOT NULL,
  material_id         BIGINT UNSIGNED NULL,
  title               VARCHAR(200) NOT NULL,
  description         TEXT NULL,
  source_type         ENUM('catalog', 'upload', 'ia') NOT NULL DEFAULT 'upload',
  status              ENUM('draft', 'pending', 'in_progress', 'done', 'cancelled')
                      NOT NULL DEFAULT 'draft',
  estimated_time_min  INT UNSIGNED NULL,
  estimated_cost      DECIMAL(10,2) NULL,
  created_at          DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at          DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_projects_user
    FOREIGN KEY (user_id) REFERENCES users(id)
    ON DELETE CASCADE,
  CONSTRAINT fk_projects_material
    FOREIGN KEY (material_id) REFERENCES materials(id)
    ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4) Fichiers associés aux projets (modèles 3D, previews, résultats, etc.)
CREATE TABLE IF NOT EXISTS files (
  id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  project_id      BIGINT UNSIGNED NOT NULL,
  path            VARCHAR(255) NOT NULL,
  original_name   VARCHAR(255) NOT NULL,
  format          ENUM('STL', 'OBJ', '3MF', 'ZIP', 'OTHER') NOT NULL DEFAULT 'OTHER',
  kind            ENUM('model', 'preview', 'result') NOT NULL DEFAULT 'model',
  size_bytes      BIGINT UNSIGNED NULL,
  created_at      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_files_project
    FOREIGN KEY (project_id) REFERENCES projects(id)
    ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5) Commandes
CREATE TABLE IF NOT EXISTS orders (
  id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id         BIGINT UNSIGNED NOT NULL,
  project_id      BIGINT UNSIGNED NOT NULL,
  status          ENUM('pending', 'in_progress', 'printing', 'post_processing', 'shipped', 'cancelled')
                  NOT NULL DEFAULT 'pending',
  total_price     DECIMAL(10,2) NULL,
  created_at      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_orders_user
    FOREIGN KEY (user_id) REFERENCES users(id)
    ON DELETE CASCADE,
  CONSTRAINT fk_orders_project
    FOREIGN KEY (project_id) REFERENCES projects(id)
    ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

