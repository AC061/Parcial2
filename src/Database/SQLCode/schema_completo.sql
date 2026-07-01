-- Base de datos del laboratorio Parcial 2
-- Ejecutar en phpMyAdmin (http://127.0.0.1/phpmyadmin/)

CREATE DATABASE IF NOT EXISTS parcial2
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE parcial2;

DROP TABLE IF EXISTS inscriptor_areas;
DROP TABLE IF EXISTS inscriptores;
DROP TABLE IF EXISTS areas_interes;
DROP TABLE IF EXISTS paises;

-- Datos de Pais
CREATE TABLE paises (
    id INT AUTO_INCREMENT NOT NULL,
    nombre VARCHAR(100) NOT NULL,
    CONSTRAINT paises_pk PRIMARY KEY (id),
    CONSTRAINT paises_nombre_uk UNIQUE (nombre)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Datos de areas de interes
CREATE TABLE areas_interes (
    id INT AUTO_INCREMENT NOT NULL,
    area VARCHAR(100) NOT NULL,
    CONSTRAINT areas_interes_pk PRIMARY KEY (id),
    CONSTRAINT areas_interes_area_uk UNIQUE (area)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Datos del Inscriptor
CREATE TABLE inscriptores (
    id INT AUTO_INCREMENT NOT NULL,
    identidad VARCHAR(20) NOT NULL,
    nombre VARCHAR(100) NOT NULL,
    apellido VARCHAR(100) NOT NULL,
    edad INT NOT NULL,
    sexo ENUM('Masculino', 'Femenino', 'Otro') NOT NULL,
    id_pais_residencia INT NOT NULL,
    id_nacionalidad INT NOT NULL,
    email VARCHAR(150) NOT NULL,
    telefono VARCHAR(20) NOT NULL,
    observaciones TEXT NOT NULL,
    fecha_registro DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    firma_datos TEXT NOT NULL,
    CONSTRAINT inscriptores_pk PRIMARY KEY (id),
    CONSTRAINT inscriptores_identidad_uk UNIQUE (identidad),
    CONSTRAINT inscriptores_email_uk UNIQUE (email),
    CONSTRAINT inscriptores_edad_chk CHECK (edad BETWEEN 1 AND 120),
    CONSTRAINT inscriptores_telefono_chk CHECK (telefono REGEXP '^[0-9]{8,15}$'),
    CONSTRAINT fk_inscriptor_pais_residencia
        FOREIGN KEY (id_pais_residencia) REFERENCES paises (id)
        ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT fk_inscriptor_nacionalidad
        FOREIGN KEY (id_nacionalidad) REFERENCES paises (id)
        ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Relacion muchos a muchos: inscriptor <-> areas de interes
CREATE TABLE inscriptor_areas (
    id INT AUTO_INCREMENT NOT NULL,
    id_inscriptor INT NOT NULL,
    id_area INT NOT NULL,
    CONSTRAINT inscriptor_areas_pk PRIMARY KEY (id),
    CONSTRAINT inscriptor_areas_uk UNIQUE (id_inscriptor, id_area),
    CONSTRAINT fk_inscriptor_areas_inscriptor
        FOREIGN KEY (id_inscriptor) REFERENCES inscriptores (id)
        ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT fk_inscriptor_areas_area
        FOREIGN KEY (id_area) REFERENCES areas_interes (id)
        ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO paises (nombre) VALUES
('Argentina'), ('Bolivia'), ('Brasil'), ('Chile'), ('Colombia'),
('Costa Rica'), ('Cuba'), ('Ecuador'), ('El Salvador'), ('Espana'),
('Estados Unidos'), ('Guatemala'), ('Honduras'), ('Mexico'), ('Nicaragua'),
('Panama'), ('Paraguay'), ('Peru'), ('Republica Dominicana'), ('Uruguay'), ('Venezuela');

INSERT INTO areas_interes (area) VALUES
('Cloud Computing'),
('Big Data'),
('Desarrollo Movil'),
('Ciberseguridad'),
('IoT'),
('Machine Learning'),
('DevOps'),
('Python');
