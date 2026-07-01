CREATE TABLE parcial2.Paises (
	Id INT auto_increment NOT NULL,
	Nombre varchar(100) NULL,
	CONSTRAINT Paises_pk PRIMARY KEY (Id)
)
CREATE TABLE parcial2.areasInteres (
	id INT auto_increment NOT NULL,
	area varchar(100) DEFAULT '"Desconocido"' NOT NULL,
	CONSTRAINT areasInteres_pk PRIMARY KEY (id)
)
CREATE TABLE parcial2.usuarios (
	id INT auto_increment NOT NULL,
	cedula varchar(10) NOT NULL,
	nombre varchar(100) NOT NULL,
	apellido varchar(100) NOT NULL,
	edad int NOT NULL,
	nacionalidad varchar(100) NOT NULL,
	email varchar(100) NOT NULL,
	telefono varchar(100) NOT NULL,
	pais varchar(100) NOT NULL,
	observaciones varchar(100) NOT NULL,
	fecha_registro datetime NOT NULL,
	tema varchar(100) NOT NULL,
	CONSTRAINT usuarios_pk PRIMARY KEY (id)
)
ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4;
