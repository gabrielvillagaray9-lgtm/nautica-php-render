-- Para la parte B: se ejecuta en la base de datos PostgreSQL de Render
-- (pestaña "Connect" de tu base de datos en el panel de Render, botón "PSQL Command"
-- para abrir una consola, o cualquier cliente SQL que admita PostgreSQL).
-- No lleva CREATE DATABASE: usa la base de datos que te haya creado Render por defecto.
CREATE TABLE IF NOT EXISTS productos (
  id SERIAL PRIMARY KEY,
  nombre VARCHAR(100) NOT NULL,
  precio DECIMAL(10, 2) NOT NULL
);
INSERT INTO productos (nombre, precio) VALUES
  ('Kayak individual', 25.00),
  ('Kayak doble', 40.00),
  ('Paddle surf', 20.00),
  ('Moto de agua', 90.00),
  ('Snorkel', 8.50);
