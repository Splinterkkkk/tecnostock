# TecnoStock

Sistema de inventario web para TecnoStock, un emprendimiento que vende accesorios tecnológicos. Reemplaza la planilla que usaban y permite llevar el catálogo de productos y sus entradas y salidas de stock.

## Qué hace

- Inicio de sesión
- Registrar, buscar, editar y desactivar productos
- Registrar entradas y salidas (el stock se actualiza solo)
- Alerta cuando el stock es menor que el mínimo
- Administrar categorías y ver el historial de movimientos

## Tecnologías

HTML5, Bootstrap 5, JavaScript, PHP 8 con PDO y MySQL (XAMPP y phpMyAdmin).

## Requisitos

- XAMPP con Apache, PHP 8 y MySQL 8.0.16 o superior (o MariaDB 10.2 o superior). Las restricciones `CHECK` de la base de datos necesitan estas versiones.
- Conexión a internet, para cargar Bootstrap y Google Fonts.

## Cómo ejecutarlo

1. Iniciar Apache y MySQL desde XAMPP.
2. Copiar el proyecto en `C:\xampp\htdocs\tecnostock`.
3. En phpMyAdmin, entrar a la pestaña **Importar** (sin seleccionar ninguna base de datos) y cargar `database/tecnostock.sql`. El script crea la base `tecnostock` con sus tablas y datos de prueba. Si se vuelve a importar, borra y recrea las tablas.
4. Si hace falta, cambiar usuario y clave en `config/db.php` (XAMPP usa `root` sin clave).
5. Abrir `http://localhost/tecnostock/`

Usuario de prueba: `admin@tecnostock.cl` / `Admin123*`

## Datos de prueba

El script incluye 1 usuario, 4 categorías, 8 productos y sus movimientos. El stock de cada producto coincide con la suma de sus entradas y salidas. Cable HDMI y Pendrive 64GB parten con stock bajo, y la Webcam HD (PER-003) parte desactivada.

## Carpetas

- `assets/` estilos y validaciones en JavaScript
- `categorias/`, `productos/`, `movimientos/` páginas de cada módulo
- `config/` conexión a la base de datos
- `database/` script SQL de la base de datos
- `docs/` análisis, casos de prueba, diagrama de la base de datos y capturas de evidencia
- `includes/` funciones y partes comunes

## Más información

- [Análisis y requerimientos](docs/analisis_requerimientos.md)
- [Casos de prueba](docs/casos_de_prueba.md)
- [Diagrama de la base de datos](docs/der_base_datos.png)
