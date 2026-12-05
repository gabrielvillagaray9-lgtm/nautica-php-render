-- Solo para la parte A (laboratorio local). Crea DOS bases de datos con datos distintos
-- para poder ver qué configuración está usando la aplicación.
CREATE DATABASE IF NOT EXISTS productos_prod;
GRANT ALL PRIVILEGES ON productos_prod.* TO 'usuario_app'@'%';
FLUSH PRIVILEGES;

USE productos;
CREATE TABLE IF NOT EXISTS productos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(100) NOT NULL,
  precio DECIMAL(10, 2) NOT NULL
);
INSERT INTO productos (nombre, precio) VALUES
  ('Kayak individual (LOCAL)', 25.00),
  ('Kayak doble (LOCAL)', 40.00),
  ('Paddle surf (LOCAL)', 20.00);

USE productos_prod;
CREATE TABLE IF NOT EXISTS productos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(100) NOT NULL,
  precio DECIMAL(10, 2) NOT NULL
);
INSERT INTO productos (nombre, precio) VALUES
  ('Kayak individual (PRODUCCION)', 25.00),
  ('Kayak doble (PRODUCCION)', 40.00),
  ('Paddle surf (PRODUCCION)', 20.00),
  ('Moto de agua (PRODUCCION)', 90.00),
  ('Snorkel (PRODUCCION)', 8.50);
