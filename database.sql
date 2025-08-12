-- Base de datos: gestor_transporte
CREATE DATABASE IF NOT EXISTS gestor_transporte CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE gestor_transporte;

-- Tabla de conductores
CREATE TABLE conductores (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(120) NOT NULL,
  tipo_licencia VARCHAR(50) NOT NULL,
  licencia_vencimiento DATE NOT NULL,
  telefono VARCHAR(30),
  vehiculo_asignado_id INT NULL,
  estado ENUM('Activo','Inactivo') DEFAULT 'Activo',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabla de vehículos
CREATE TABLE vehiculos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  patente VARCHAR(20) NOT NULL UNIQUE,
  marca VARCHAR(80) NOT NULL,
  modelo VARCHAR(80) NOT NULL,
  anio SMALLINT NOT NULL,
  capacidad_tn DECIMAL(6,2) NULL,
  estado ENUM('Activo','Inactivo','Mantenimiento') DEFAULT 'Activo',
  ultima_ubicacion VARCHAR(120),
  foto VARCHAR(255),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Relación opcional después de crear vehiculos
ALTER TABLE conductores
  ADD CONSTRAINT fk_conductor_vehiculo FOREIGN KEY (vehiculo_asignado_id) REFERENCES vehiculos(id) ON DELETE SET NULL;

-- Tabla de viajes
CREATE TABLE viajes (
  id INT AUTO_INCREMENT PRIMARY KEY,
  origen VARCHAR(120) NOT NULL,
  destino VARCHAR(120) NOT NULL,
  fecha_salida DATETIME NOT NULL,
  fecha_llegada_estimada DATETIME NULL,
  vehiculo_id INT NOT NULL,
  conductor_id INT NOT NULL,
  estado ENUM('Pendiente','En curso','Completado','Cancelado') DEFAULT 'Pendiente',
  notas TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_viaje_vehiculo FOREIGN KEY (vehiculo_id) REFERENCES vehiculos(id) ON DELETE RESTRICT,
  CONSTRAINT fk_viaje_conductor FOREIGN KEY (conductor_id) REFERENCES conductores(id) ON DELETE RESTRICT
);

-- Tabla de costos de viaje
CREATE TABLE viaje_costos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  viaje_id INT NOT NULL,
  tipo ENUM('Combustible','Peajes','Extras','Otro') NOT NULL,
  monto DECIMAL(10,2) NOT NULL,
  descripcion VARCHAR(255),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_costos_viaje FOREIGN KEY (viaje_id) REFERENCES viajes(id) ON DELETE CASCADE
);

-- Tabla de documentos
CREATE TABLE documentos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  tipo VARCHAR(100) NOT NULL,
  vehiculo_id INT NULL,
  conductor_id INT NULL,
  fecha_vencimiento DATE NOT NULL,
  archivo VARCHAR(255) NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_doc_vehiculo FOREIGN KEY (vehiculo_id) REFERENCES vehiculos(id) ON DELETE CASCADE,
  CONSTRAINT fk_doc_conductor FOREIGN KEY (conductor_id) REFERENCES conductores(id) ON DELETE CASCADE
);

-- Datos de ejemplo
INSERT INTO vehiculos (patente, marca, modelo, anio, capacidad_tn, estado, ultima_ubicacion) VALUES
('ABC123','Mercedes-Benz','Actros',2021,20,'Activo','Rosario'),
('DEF456','Scania','R450',2019,18,'Mantenimiento','Buenos Aires'),
('GHI789','Volvo','FH',2020,22,'Inactivo','Córdoba');

INSERT INTO conductores (nombre, tipo_licencia, licencia_vencimiento, telefono, vehiculo_asignado_id, estado) VALUES
('Juan Pérez','C+E','2026-05-10','123456789',1,'Activo'),
('María López','C','2025-11-30','987654321',NULL,'Activo'),
('Carlos Ruiz','C+E','2025-09-15','555666777',2,'Activo');

INSERT INTO viajes (origen, destino, fecha_salida, fecha_llegada_estimada, vehiculo_id, conductor_id, estado, notas) VALUES
('Rosario','Córdoba','2025-08-12 08:00:00','2025-08-12 16:00:00',1,1,'En curso','Entregar documentación al llegar'),
('Buenos Aires','Mendoza','2025-08-13 07:00:00','2025-08-13 19:00:00',1,2,'Pendiente','Revisar combustible'),
('Santa Fe','Salta','2025-08-14 09:00:00','2025-08-14 22:00:00',2,3,'Completado','Ruta sin novedades');

INSERT INTO viaje_costos (viaje_id, tipo, monto, descripcion) VALUES
(1,'Combustible',12000,'Carga completa'),
(1,'Peajes',2500,'Autopista'),
(1,'Extras',800,'Snacks'),
(2,'Combustible',15000,'Tanque 80%'),
(3,'Combustible',18000,'Tanque lleno');

INSERT INTO documentos (tipo, vehiculo_id, fecha_vencimiento, archivo) VALUES
('Seguro',1,'2025-08-20','/uploads/seguro_ABC123.pdf'),
('VTV',2,'2025-08-10','/uploads/vtv_DEF456.pdf');

INSERT INTO documentos (tipo, conductor_id, fecha_vencimiento, archivo) VALUES
('Licencia',1,'2025-09-05','/uploads/licencia_juan.pdf');
