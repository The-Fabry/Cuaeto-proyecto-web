CREATE DATABASE IF NOT EXISTS cuarto CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE cuarto;

CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario VARCHAR(50) NOT NULL UNIQUE,
    clave VARCHAR(255) NOT NULL,
    nombre VARCHAR(100) NOT NULL,
    rol ENUM('admin','cliente') NOT NULL DEFAULT 'cliente',
    activo TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS productos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(120) NOT NULL,
    descripcion TEXT NOT NULL,
    precio DECIMAL(10,2) NOT NULL,
    imagen VARCHAR(255) DEFAULT NULL,
    estado TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS ventas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    fecha DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    usuario_id INT NULL,
    total DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    CONSTRAINT fk_ventas_usuario
        FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
        ON UPDATE CASCADE
        ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS detalle_venta (
    id INT AUTO_INCREMENT PRIMARY KEY,
    venta_id INT NOT NULL,
    producto_id INT NOT NULL,
    cantidad INT NOT NULL,
    subtotal DECIMAL(10,2) NOT NULL,
    CONSTRAINT fk_detalle_venta_venta
        FOREIGN KEY (venta_id) REFERENCES ventas(id)
        ON UPDATE CASCADE
        ON DELETE CASCADE,
    CONSTRAINT fk_detalle_venta_producto
        FOREIGN KEY (producto_id) REFERENCES productos(id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
);

INSERT INTO usuarios (usuario, clave, nombre, rol) VALUES
('admin', 'admin123', 'Administrador', 'admin'),
('cliente', 'cliente123', 'Cliente Demo', 'cliente')
ON DUPLICATE KEY UPDATE usuario = usuario;

INSERT INTO productos (nombre, descripcion, precio, imagen) VALUES
('Laptop Nova 14', 'Portátil ligera para clases, oficina y tareas con rendimiento fluido.', 799.99, NULL),
('Smartphone Pulse X', 'Pantalla AMOLED, cámara nítida y batería de larga duración.', 459.50, NULL),
('Audífonos Wave Pro', 'Cancelación de ruido y sonido potente para música y videollamadas.', 129.90, NULL),
('Smartwatch Orbit', 'Control de salud, notificaciones y diseño elegante para el día a día.', 189.00, NULL)
ON DUPLICATE KEY UPDATE nombre = nombre;