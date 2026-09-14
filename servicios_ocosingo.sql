-- =========================================================
-- BASE DE DATOS: SERVICIOS OCOSINGO
-- Adaptada a la misma lógica del proyecto Rutea.
-- bandera: 1 = administrador, 2 = prestador, 3 = cliente
-- =========================================================

CREATE DATABASE IF NOT EXISTS servicios_ocosingo
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE servicios_ocosingo;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS comentarios;
DROP TABLE IF EXISTS favoritos;
DROP TABLE IF EXISTS resenas;
DROP TABLE IF EXISTS ordenes;
DROP TABLE IF EXISTS cotizaciones;
DROP TABLE IF EXISTS solicitudes;
DROP TABLE IF EXISTS servicios;
DROP TABLE IF EXISTS categorias;
DROP TABLE IF EXISTS prestadores;
DROP TABLE IF EXISTS usuarios;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE usuarios (
    id_usuario INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(120) NOT NULL,
    correo VARCHAR(150) NOT NULL UNIQUE,
    telefono VARCHAR(20) DEFAULT NULL,
    usuario VARCHAR(60) NOT NULL UNIQUE,
    password VARCHAR(120) NOT NULL,
    bandera TINYINT NOT NULL DEFAULT 3 COMMENT '1=Administrador, 2=Prestador, 3=Cliente',
    estado ENUM('activo','inactivo') NOT NULL DEFAULT 'activo',
    fecha_registro TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE prestadores (
    id_prestador INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT NOT NULL UNIQUE,
    nombre_comercial VARCHAR(140) NOT NULL,
    especialidad VARCHAR(120) NOT NULL,
    descripcion TEXT DEFAULT NULL,
    direccion VARCHAR(220) DEFAULT NULL,
    disponibilidad VARCHAR(160) DEFAULT NULL,
    radio_cobertura INT NOT NULL DEFAULT 15,
    foto VARCHAR(255) DEFAULT NULL,
    estado_verificacion ENUM('pendiente','verificado','rechazado') NOT NULL DEFAULT 'pendiente',
    estado ENUM('activo','inactivo') NOT NULL DEFAULT 'activo',
    fecha_registro TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_prestadores_usuario
        FOREIGN KEY (id_usuario) REFERENCES usuarios(id_usuario)
        ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE categorias (
    id_categoria INT AUTO_INCREMENT PRIMARY KEY,
    nombre_categoria VARCHAR(100) NOT NULL UNIQUE,
    descripcion VARCHAR(255) DEFAULT NULL,
    icono VARCHAR(100) DEFAULT 'services',
    estado ENUM('activo','inactivo') NOT NULL DEFAULT 'activo',
    fecha_registro TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE servicios (
    id_servicio INT AUTO_INCREMENT PRIMARY KEY,
    id_prestador INT NOT NULL,
    id_categoria INT NOT NULL,
    nombre_servicio VARCHAR(150) NOT NULL,
    descripcion TEXT DEFAULT NULL,
    precio_base DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    modalidad ENUM('por_servicio','por_hora','por_proyecto','cotizacion') NOT NULL DEFAULT 'por_servicio',
    tiempo_estimado VARCHAR(100) DEFAULT NULL,
    estado ENUM('activo','inactivo') NOT NULL DEFAULT 'activo',
    fecha_registro TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_servicios_prestador
        FOREIGN KEY (id_prestador) REFERENCES prestadores(id_prestador)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_servicios_categoria
        FOREIGN KEY (id_categoria) REFERENCES categorias(id_categoria)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE solicitudes (
    id_solicitud INT AUTO_INCREMENT PRIMARY KEY,
    id_cliente INT NOT NULL,
    id_servicio INT NOT NULL,
    descripcion TEXT NOT NULL,
    direccion VARCHAR(220) DEFAULT NULL,
    fecha_preferida DATETIME DEFAULT NULL,
    presupuesto DECIMAL(10,2) DEFAULT NULL,
    estado ENUM('pendiente','en_revision','cotizada','aceptada','cancelada','completada') NOT NULL DEFAULT 'pendiente',
    fecha_registro TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_solicitudes_cliente
        FOREIGN KEY (id_cliente) REFERENCES usuarios(id_usuario)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_solicitudes_servicio
        FOREIGN KEY (id_servicio) REFERENCES servicios(id_servicio)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE cotizaciones (
    id_cotizacion INT AUTO_INCREMENT PRIMARY KEY,
    id_solicitud INT NOT NULL,
    id_prestador INT NOT NULL,
    monto DECIMAL(10,2) NOT NULL,
    descripcion TEXT DEFAULT NULL,
    tiempo_estimado VARCHAR(100) DEFAULT NULL,
    estado ENUM('enviada','aceptada','rechazada') NOT NULL DEFAULT 'enviada',
    fecha_registro TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_cotizacion_solicitud_prestador (id_solicitud, id_prestador),
    CONSTRAINT fk_cotizaciones_solicitud
        FOREIGN KEY (id_solicitud) REFERENCES solicitudes(id_solicitud)
        ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_cotizaciones_prestador
        FOREIGN KEY (id_prestador) REFERENCES prestadores(id_prestador)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE ordenes (
    id_orden INT AUTO_INCREMENT PRIMARY KEY,
    id_cotizacion INT NOT NULL UNIQUE,
    total DECIMAL(10,2) NOT NULL,
    estado ENUM('pendiente','en_proceso','completada','cancelada') NOT NULL DEFAULT 'pendiente',
    fecha_inicio DATETIME DEFAULT NULL,
    fecha_finalizacion DATETIME DEFAULT NULL,
    fecha_registro TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_ordenes_cotizacion
        FOREIGN KEY (id_cotizacion) REFERENCES cotizaciones(id_cotizacion)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE resenas (
    id_resena INT AUTO_INCREMENT PRIMARY KEY,
    id_cliente INT NOT NULL,
    id_servicio INT NOT NULL,
    calificacion TINYINT UNSIGNED NOT NULL,
    comentario VARCHAR(600) DEFAULT NULL,
    estado ENUM('visible','oculta') NOT NULL DEFAULT 'visible',
    fecha_registro TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT chk_resena_calificacion CHECK (calificacion BETWEEN 1 AND 5),
    CONSTRAINT fk_resenas_cliente
        FOREIGN KEY (id_cliente) REFERENCES usuarios(id_usuario)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_resenas_servicio
        FOREIGN KEY (id_servicio) REFERENCES servicios(id_servicio)
        ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB;


CREATE TABLE comentarios (
    id_comentario INT AUTO_INCREMENT PRIMARY KEY,
    id_cliente INT NOT NULL,
    id_servicio INT NOT NULL,
    comentario VARCHAR(800) NOT NULL,
    estado ENUM('visible','oculto') NOT NULL DEFAULT 'visible',
    fecha_registro TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_comentarios_cliente
        FOREIGN KEY (id_cliente) REFERENCES usuarios(id_usuario)
        ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_comentarios_servicio
        FOREIGN KEY (id_servicio) REFERENCES servicios(id_servicio)
        ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE favoritos (
    id_favorito INT AUTO_INCREMENT PRIMARY KEY,
    id_cliente INT NOT NULL,
    id_servicio INT NOT NULL,
    fecha_registro TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_favorito_cliente_servicio (id_cliente, id_servicio),
    CONSTRAINT fk_favoritos_cliente
        FOREIGN KEY (id_cliente) REFERENCES usuarios(id_usuario)
        ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_favoritos_servicio
        FOREIGN KEY (id_servicio) REFERENCES servicios(id_servicio)
        ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------------------------------------------------------
-- DATOS DE PRUEBA
-- Contraseñas en texto simple para conservar la lógica de Rutea.
-- En producción deben migrarse a password_hash/password_verify.
-- ---------------------------------------------------------
INSERT INTO usuarios (nombre, correo, telefono, usuario, password, bandera, estado) VALUES
('Administrador Servicios Ocosingo', 'admin@serviciosocosingo.local', '9190000001', 'admin', 'admin123', 1, 'activo'),
('Carlos Hernández', 'carlos@serviciosocosingo.local', '9191234567', 'carlos', 'prestador123', 2, 'activo'),
('María González', 'maria@serviciosocosingo.local', '9192345678', 'maria', 'cliente123', 3, 'activo'),
('Luis Gómez', 'luis@serviciosocosingo.local', '9193456789', 'luis', 'prestador123', 2, 'activo');

INSERT INTO prestadores (id_usuario, nombre_comercial, especialidad, descripcion, direccion, disponibilidad, radio_cobertura, estado_verificacion, estado) VALUES
(2, 'Carlos Servicios Eléctricos', 'Electricidad', 'Instalaciones, mantenimiento y reparación eléctrica para hogares y pequeños negocios.', 'Ocosingo, Chiapas', 'Lunes a sábado de 8:00 a 18:00', 20, 'verificado', 'activo'),
(4, 'Soluciones del Hogar Luis', 'Plomería', 'Reparación de fugas, tuberías, llaves, sanitarios y mantenimiento general.', 'Ocosingo, Chiapas', 'Lunes a domingo de 9:00 a 19:00', 15, 'verificado', 'activo');

INSERT INTO categorias (nombre_categoria, descripcion, icono, estado) VALUES
('Electricidad', 'Instalaciones, mantenimiento y reparaciones eléctricas.', 'electric', 'activo'),
('Plomería', 'Instalación y reparación de tuberías, fugas y sistemas de agua.', 'plumbing', 'activo'),
('Carpintería', 'Fabricación, reparación y mantenimiento de muebles de madera.', 'carpentry', 'activo'),
('Albañilería', 'Construcción, reparación y mantenimiento del hogar.', 'construction', 'activo'),
('Pintura', 'Pintura interior, exterior y acabados.', 'paint', 'activo'),
('Tecnología', 'Soporte técnico, computadoras, redes y dispositivos.', 'technology', 'activo');

INSERT INTO servicios (id_prestador, id_categoria, nombre_servicio, descripcion, precio_base, modalidad, tiempo_estimado, estado) VALUES
(1, 1, 'Instalación eléctrica residencial', 'Instalación y revisión de contactos, lámparas, interruptores y cableado.', 350.00, 'por_servicio', '1 a 3 horas', 'activo'),
(1, 1, 'Revisión de falla eléctrica', 'Diagnóstico de apagones, cortos o contactos sin energía.', 250.00, 'por_servicio', '1 a 2 horas', 'activo'),
(2, 2, 'Reparación de fugas de agua', 'Localización y reparación de fugas domésticas.', 300.00, 'por_servicio', '1 a 2 horas', 'activo');

INSERT INTO solicitudes (id_cliente, id_servicio, descripcion, direccion, fecha_preferida, presupuesto, estado) VALUES
(3, 1, 'Necesito instalar dos contactos y revisar una lámpara que parpadea.', 'Barrio Guadalupe, Ocosingo, Chiapas', DATE_ADD(NOW(), INTERVAL 2 DAY), 800.00, 'cotizada');

INSERT INTO cotizaciones (id_solicitud, id_prestador, monto, descripcion, tiempo_estimado, estado) VALUES
(1, 1, 650.00, 'Incluye revisión, instalación de dos contactos y mano de obra.', '2 horas', 'enviada');

INSERT INTO resenas (id_cliente, id_servicio, calificacion, comentario, estado) VALUES
(3, 2, 5, 'Buena atención y explicación clara del problema.', 'visible');

INSERT INTO comentarios (id_cliente, id_servicio, comentario, estado) VALUES
(3, 1, '¿El precio base incluye materiales o solo la mano de obra?', 'visible');
