-- Base de datos para Fórmula 1 CRUD
-- Crear la base de datos
CREATE DATABASE IF NOT EXISTS formula1_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE formula1_db;

-- Tabla de Marcas
CREATE TABLE IF NOT EXISTS marcas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla de Colores
CREATE TABLE IF NOT EXISTS colores (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL UNIQUE,
    hex VARCHAR(7) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla de Carros
CREATE TABLE IF NOT EXISTS carros (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(200) NOT NULL,
    marca_id INT NOT NULL,
    año INT NOT NULL,
    color_id INT NOT NULL,
    piloto VARCHAR(100) NULL,
    descripcion TEXT NULL,
    imagen VARCHAR(255) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (marca_id) REFERENCES marcas(id) ON DELETE RESTRICT ON UPDATE CASCADE,
    FOREIGN KEY (color_id) REFERENCES colores(id) ON DELETE RESTRICT ON UPDATE CASCADE,
    INDEX idx_marca (marca_id),
    INDEX idx_color (color_id),
    INDEX idx_año (año)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insertar datos iniciales de Marcas
INSERT INTO marcas (nombre) VALUES
('Ferrari'),
('Mercedes'),
('Red Bull Racing'),
('McLaren'),
('Aston Martin'),
('Alpine'),
('AlphaTauri'),
('Alfa Romeo'),
('Williams'),
('Haas');

-- Insertar datos iniciales de Colores
INSERT INTO colores (nombre, hex) VALUES
('Rojo', '#E10600'),
('Negro', '#000000'),
('Azul', '#1E41FF'),
('Amarillo', '#FFD700'),
('Verde', '#00665E'),
('Blanco', '#FFFFFF'),
('Naranja', '#FF6B00'),
('Rosa', '#FF1493'),
('Plata', '#C0C0C0'),
('Dorado', '#FFD700');

-- Insertar algunos carros de ejemplo
INSERT INTO carros (nombre, marca_id, año, color_id, piloto, descripcion) VALUES
('SF-23', 1, 2023, 1, 'Charles Leclerc', 'Monoplaza de Ferrari para la temporada 2023'),
('W14', 2, 2023, 2, 'Lewis Hamilton', 'Monoplaza de Mercedes para la temporada 2023'),
('RB19', 3, 2023, 3, 'Max Verstappen', 'Monoplaza de Red Bull Racing para la temporada 2023'),
('MCL60', 4, 2023, 4, 'Lando Norris', 'Monoplaza de McLaren para la temporada 2023'),
('AMR23', 5, 2023, 5, 'Fernando Alonso', 'Monoplaza de Aston Martin para la temporada 2023'),
('A523', 6, 2023, 3, 'Esteban Ocon', 'Monoplaza de Alpine para la temporada 2023'),
('AT04', 7, 2023, 7, 'Yuki Tsunoda', 'Monoplaza de AlphaTauri para la temporada 2023'),
('C43', 8, 2023, 1, 'Valtteri Bottas', 'Monoplaza de Alfa Romeo para la temporada 2023'),
('FW45', 9, 2023, 6, 'Alexander Albon', 'Monoplaza de Williams para la temporada 2023');

