-- Sistema de Gestión de Ventas
-- Estructura de la base de datos (PostgreSQL)

-- Catálogo de productos
CREATE TABLE IF NOT EXISTS productos (
  producto_id SERIAL PRIMARY KEY,
  nombre      VARCHAR(100) NOT NULL,
  descripcion TEXT,
  precio      NUMERIC(10,2) NOT NULL DEFAULT 0,
  stock       INTEGER NOT NULL DEFAULT 0
);

-- Clientes del negocio
CREATE TABLE IF NOT EXISTS clientes (
  cliente_id SERIAL PRIMARY KEY,
  nombre     VARCHAR(80) NOT NULL,
  apellido   VARCHAR(80) NOT NULL,
  email      VARCHAR(120) NOT NULL UNIQUE,
  telefono   VARCHAR(20)
);

-- Cabecera de las ventas
CREATE TABLE IF NOT EXISTS ventas (
  venta_id   SERIAL PRIMARY KEY,
  cliente_id INTEGER NOT NULL,
  fecha      TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  total      NUMERIC(10,2) NOT NULL DEFAULT 0,
  CONSTRAINT fk_ventas_cliente FOREIGN KEY (cliente_id)
    REFERENCES clientes (cliente_id)
    ON UPDATE CASCADE
    ON DELETE RESTRICT
);

CREATE INDEX IF NOT EXISTS idx_ventas_cliente ON ventas (cliente_id);

-- Productos incluidos en cada venta
CREATE TABLE IF NOT EXISTS detalle_ventas (
  detalle_id      SERIAL PRIMARY KEY,
  venta_id        INTEGER NOT NULL,
  producto_id     INTEGER NOT NULL,
  cantidad        INTEGER NOT NULL CHECK (cantidad > 0),
  precio_unitario NUMERIC(10,2) NOT NULL,
  subtotal        NUMERIC(10,2) NOT NULL,
  CONSTRAINT fk_detalle_venta FOREIGN KEY (venta_id)
    REFERENCES ventas (venta_id)
    ON UPDATE CASCADE
    ON DELETE CASCADE,
  CONSTRAINT fk_detalle_producto FOREIGN KEY (producto_id)
    REFERENCES productos (producto_id)
    ON UPDATE CASCADE
    ON DELETE RESTRICT
);

CREATE INDEX IF NOT EXISTS idx_detalle_venta ON detalle_ventas (venta_id);
CREATE INDEX IF NOT EXISTS idx_detalle_producto ON detalle_ventas (producto_id);
