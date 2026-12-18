# Sistema de Gestión de Ventas

Aplicación web desarrollada en PHP para administrar productos, clientes y ventas de un negocio.

## Funcionalidades

- Registro, edición, listado y eliminación de productos con control de stock.
- Registro, edición, listado y eliminación de clientes.
- Registro de ventas con uno o varios productos: calcula subtotales y total, y descuenta el stock automáticamente.
- Historial de ventas con su detalle por cliente.
- Panel principal con un resumen del sistema.

## Tecnologías

- PHP 8.4 con Apache (en Docker)
- PostgreSQL 18.7 (en Docker)
- Docker y Docker Compose
- PDO para el acceso a datos
- HTML5, CSS3 y JavaScript

## Requisitos

- Docker Desktop

## Puesta en marcha

1. Crea tu archivo de variables de entorno a partir de la plantilla y ajusta las credenciales:
   ```
   copy .env.example .env    (Windows)
   cp .env.example .env      (Linux/macOS)
   ```
2. Construye y levanta todos los servicios:
   ```
   docker compose up -d --build
   ```
3. Abre la aplicación en el navegador: `http://localhost:8000`.
4. Adminer (administrador de la base de datos) está disponible en `http://localhost:8080` con estos datos:
   - Sistema: PostgreSQL
   - Servidor: `db`
   - Usuario y contraseña: los definidos en tu `.env`
   - Base de datos: `gestion_ventas`

Las credenciales se leen del archivo `.env`, que está en `.gitignore` y por eso no se sube al repositorio. Si ejecutas PHP fuera de Docker, `config/conexion.php` usa por defecto `localhost:5432`.

Los scripts de `database/` se ejecutan automáticamente la primera vez que se crea el contenedor: primero la estructura y después los datos de ejemplo.

> Para reiniciar la base de datos desde cero (borra los datos guardados):
> ```
> docker compose down -v
> docker compose up -d
> ```

## Estructura del proyecto

```
assets/             Hojas de estilo y recursos estáticos
config/             Configuración y conexión a la base de datos
database/           Scripts SQL de estructura y datos de ejemplo
includes/           Fragmentos reutilizables (cabecera, pie, funciones)
clientes/           Módulo de clientes
productos/          Módulo de productos
ventas/             Módulo de ventas
docker-compose.yml  Servicios de Docker (PHP, PostgreSQL y Adminer)
Dockerfile          Imagen de PHP + Apache
index.php           Panel principal
```

## Base de datos

El sistema usa cuatro tablas:

- `productos`: catálogo de productos con precio y stock.
- `clientes`: datos de contacto de los clientes.
- `ventas`: cabecera de cada venta (cliente, fecha y total).
- `detalle_ventas`: productos y cantidades de cada venta.
