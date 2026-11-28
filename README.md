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

## Cómo ejecutarlo

1. Iniciar Apache y MySQL desde XAMPP.
2. Copiar el proyecto en `C:\xampp\htdocs\tecnostock`.
3. En phpMyAdmin, importar `database/tecnostock.sql`.
4. Si hace falta, cambiar usuario y clave en `config/db.php` (XAMPP usa `root` sin clave).
5. Abrir `http://localhost/tecnostock/`

Usuario de prueba: `admin@tecnostock.cl` / `Admin123*`

## Carpetas

- `assets/` estilos y validaciones en JavaScript
- `categorias/`, `productos/`, `movimientos/` páginas de cada módulo
- `config/` conexión a la base de datos
- `database/` script SQL y respaldo
- `docs/` análisis, casos de prueba y capturas
- `includes/` funciones y partes comunes

## Más información

- [Análisis y requerimientos](docs/analisis_requerimientos.md)
- [Casos de prueba](docs/casos_de_prueba.md)
