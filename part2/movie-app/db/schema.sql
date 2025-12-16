-- Estructura i dades de prova per a movie-app (MariaDB/MySQL)
CREATE DATABASE IF NOT EXISTS movies CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE movies;

CREATE TABLE IF NOT EXISTS movies (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(255) NOT NULL,
  description TEXT NOT NULL,
  poster VARCHAR(255) DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO movies (title, description, poster) VALUES
  ('Inception', 'Dom Cobb és un lladre que roba secrets dels somnis.', 'uploads/inception.jpg'),
  ('Interstellar', 'Un equip travessa un forat de cuc per trobar un nou planeta habitable.', 'uploads/interstellar.jpg'),
  ('The Dark Knight', 'Batman s\'enfronta al Joker en una Gotham al límit.', 'uploads/dark-knight.jpg');
