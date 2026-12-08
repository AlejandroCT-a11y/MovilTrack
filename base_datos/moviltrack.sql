CREATE DATABASE IF NOT EXISTS moviltrack
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE moviltrack;

CREATE TABLE IF NOT EXISTS aplicaciones (
    id_aplicacion INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL UNIQUE,
    descripcion VARCHAR(255),
    categoria ENUM('Productiva', 'No productiva') NOT NULL,
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS encuestados (
    id_encuestado INT AUTO_INCREMENT PRIMARY KEY,
    edad INT NOT NULL,
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CHECK (edad BETWEEN 1 AND 120)
);

CREATE TABLE IF NOT EXISTS respuestas_encuesta (
    id_respuesta INT AUTO_INCREMENT PRIMARY KEY,
    id_encuestado INT NOT NULL,
    id_aplicacion INT NOT NULL,
    horas_uso DECIMAL(4,2) NOT NULL,
    fecha_encuesta DATE NOT NULL,
    FOREIGN KEY (id_encuestado)
        REFERENCES encuestados(id_encuestado)
        ON DELETE CASCADE,
    FOREIGN KEY (id_aplicacion)
        REFERENCES aplicaciones(id_aplicacion)
        ON DELETE RESTRICT,
    CHECK (horas_uso BETWEEN 0 AND 24)
);

INSERT IGNORE INTO aplicaciones
(nombre, descripcion, categoria)
VALUES
('WhatsApp', 'Mensajeria', 'Productiva'),
('Google Drive', 'Almacenamiento', 'Productiva'),
('YouTube', 'Videos', 'No productiva'),
('TikTok', 'Red social', 'No productiva'),
('Google Classroom', 'Educacion', 'Productiva');