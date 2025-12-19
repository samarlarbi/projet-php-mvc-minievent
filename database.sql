
CREATE DATABASE IF NOT EXISTS minievent_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE minievent_db;

CREATE TABLE IF NOT EXISTS events (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    date DATETIME NOT NULL,
    location VARCHAR(255) NOT NULL,
    seats INT NOT NULL DEFAULT 0,
    image VARCHAR(500) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS reservations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    event_id INT NOT NULL,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    phone VARCHAR(50) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (event_id) REFERENCES events(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- administrateur par défaut
-- Username: admin
-- Password: admin123

INSERT INTO admin (username, password_hash) VALUES 
('admin', '$2y$12$ZvQU5x7qzIZgQzNgwl930elHtpETfZOVeYOVDbugUsZdarpJ5LT6q');

INSERT INTO events (title, description, date, location, seats, image) VALUES
('Concert de Jazz', 'Un magnifique concert de jazz avec des artistes locaux et internationaux. Venez profiter d\'une soirée musicale exceptionnelle.', '2024-12-15 20:00:00', 'Salle des Fêtes, Paris', 150, 'https://images.unsplash.com/photo-1493225457124-a3eb161ffa5f?w=800'),
('Conférence Tech', 'Conférence sur les dernières innovations technologiques avec des experts du secteur. Networking et échanges garantis.', '2024-12-20 14:00:00', 'Centre de Congrès, Lyon', 200, 'https://images.unsplash.com/photo-1505373877841-8d25f7d46678?w=800'),
('Festival de Cuisine', 'Découvrez les saveurs du monde lors de ce festival gastronomique. Dégustations, ateliers et rencontres avec des chefs.', '2024-12-25 12:00:00', 'Parc des Expositions, Marseille', 300, 'https://images.unsplash.com/photo-1556910103-1c02745aae4d?w=800');

