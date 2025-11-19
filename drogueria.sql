CREATE DATABASE IF NOT EXISTS drogueria_db CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE drogueria_db;

CREATE TABLE usuarios (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombres VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  clave VARCHAR(255) NOT NULL,
  telefono VARCHAR(30),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE productos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  sku VARCHAR(50) UNIQUE,
  nombre VARCHAR(150) NOT NULL,
  descripcion TEXT,
  precio INT NOT NULL,
  imagen VARCHAR(255),
  categoria VARCHAR(80),
  creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE pedidos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  usuario_id INT NULL,
  total INT NOT NULL,
  estado VARCHAR(50) DEFAULT 'Pendiente',
  creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE SET NULL
);

CREATE TABLE pedido_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  pedido_id INT NOT NULL,
  producto_id INT NULL,
  nombre VARCHAR(150),
  precio INT,
  cantidad INT DEFAULT 1,
  FOREIGN KEY (pedido_id) REFERENCES pedidos(id) ON DELETE CASCADE
);

INSERT INTO productos (sku,nombre,descripcion,precio,imagen,categoria) VALUES
('P001','Paracetamol 500 mg','Analgesico y antipirético. Caja x20 cápsulas.',5000,'imagenes/paracetamol.jpg','Medicamentos'),
('P002','Ibuprofeno 400 mg','Antiinflamatorio. Caja x20 tabletas.',7000,'imagenes/ibuprofeno.jpg','Medicamentos'),
('P003','Termómetro digital','Termómetro digital portátil.',25000,'imagenes/termometro.jpg','Ortopedia'),
('P004','Alcohol antiséptico 500 ml','Alcohol 70%. Uso médico.',8000,'imagenes/alcohol.jpg','Higiene');
