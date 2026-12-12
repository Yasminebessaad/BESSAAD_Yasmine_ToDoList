CREATE DATABASE IF NOT EXISTS todolist
CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE todolist;

DROP TABLE IF EXISTS tasks;

CREATE TABLE tasks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    done TINYINT(1) NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Données de test
INSERT INTO tasks (title, done) VALUES
('Finaliser l\'architecture MVC en PHP', 1),
('Implémenter les requêtes préparées PDO', 0),
('Tester le pattern Post-Redirect-Get (PRG)', 0);