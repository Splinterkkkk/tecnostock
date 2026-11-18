# Análisis y requerimientos - TecnoStock

## Problema

TecnoStock lleva sus productos en una planilla y eso ha generado códigos repetidos, cantidades mal registradas y poca claridad sobre el stock real.

## Solución y alcance

Una aplicación web que funciona en un servidor local (XAMPP). El encargado de inventario mantiene el catálogo, registra las entradas y salidas y ve una alerta cuando un producto tiene poco stock.

No incluye pantalla para crear usuarios (el usuario viene en el script de la base de datos), ni ventas, facturas, proveedores o reportes. Los productos no se eliminan, solo se desactivan.

## Actor

Encargado de inventario: administra productos, categorías y movimientos.

## Requerimientos funcionales

| ID | Qué debe hacer | Dónde está | Pruebas |
|---|---|---|---|
| RF-01 | Iniciar sesión | `index.php`, `logout.php` | PR-05 a PR-09 |
| RF-02 | Registrar productos (código, nombre, categoría, descripción, precio, stock actual y mínimo) | `productos/crear.php` | PR-14 a PR-18, PR-35, PR-36 |
| RF-03 | Ver el listado de productos | `productos/index.php` | PR-14 |
| RF-04 | Buscar por nombre, código o categoría | `productos/index.php` | PR-19 a PR-21, PR-37 |
| RF-05 | Modificar precio, descripción, categoría y cantidades | `productos/editar.php` | PR-22, PR-23 |
| RF-06 | Desactivar productos | `productos/estado.php` | PR-24, PR-25 |
| RF-07 | Registrar entradas y salidas | `movimientos/registrar.php` | PR-26 a PR-29, PR-32, PR-33 |
| RF-08 | Alertar cuando el stock sea menor que el mínimo | `dashboard.php`, `productos/index.php` | PR-01, PR-30, PR-34 |
| RF-09 | Administrar categorías (apoya al RF-02) | `categorias/` | PR-10 a PR-13 |
| RF-10 | Ver el historial de movimientos (apoya al RF-07) | `movimientos/index.php` | PR-31 |

## Reglas de negocio

| ID | Regla | Cómo se cumple | Pruebas |
|---|---|---|---|
| RN-01 | El código no puede repetirse | `UNIQUE` en la base de datos y revisión en PHP | PR-02, PR-15 |
| RN-02 | Precio, stocks y cantidades no pueden ser negativos | `CHECK` en la base de datos y validación en JavaScript y PHP | PR-03, PR-16 a PR-18, PR-29 |
| RN-03 | Todo movimiento guarda fecha, tipo, cantidad, producto y usuario | Columnas obligatorias en la tabla `movimiento` | PR-26, PR-27, PR-31 |
| RN-04 | Una salida no puede dejar el stock bajo cero | `aplicar_movimiento` solo descuenta si hay stock suficiente | PR-28, PR-33 |
| RN-05 | Un producto con movimientos se desactiva, no se elimina | Clave foránea y botón "Desactivar" (no hay opción de borrar) | PR-04, PR-24 |
| RN-06 | El stock se actualiza solo en cada movimiento válido | `aplicar_movimiento` en `includes/inventario.php` | PR-23, PR-26, PR-27 |

## Requisitos técnicos

- Funciona con XAMPP (Apache, PHP 8 y MySQL), sin frameworks complejos.
- Interfaz con Bootstrap, adaptable a la pantalla (PR-06, PR-28, PR-30).
- Validaciones en JavaScript, repetidas en PHP (`assets/js/validaciones.js` y `includes/funciones.php`).
- Consultas preparadas con PDO, claves guardadas con hash y textos escapados al mostrarse (PR-38).
- Si la base de datos no responde, se muestra un mensaje claro (PR-39).

## Base de datos

Son cuatro tablas: `usuario`, `categoria`, `producto` y `movimiento`. Una categoría tiene muchos productos, y un producto tiene muchos movimientos. Cada movimiento lo registra un usuario. El diagrama está en `docs/der_base_datos.png` y el detalle de claves y restricciones en `database/tecnostock.sql`.

Normalización: cada campo guarda un solo valor, todas las tablas tienen clave primaria simple y los datos de categoría y usuario no se repiten en otras tablas. El `stock_actual` se podría calcular con los movimientos, pero se guarda en `producto` para consultarlo más rápido. Solo lo modifica `aplicar_movimiento`, así que se mantiene correcto.

## Decisiones

- El stock inicial de un producto nuevo se guarda como una entrada, y si se edita el stock se guarda un movimiento de ajuste. Así todo cambio de stock tiene fecha y responsable.
- La cantidad de un movimiento debe ser mayor que 0, porque un movimiento de 0 unidades no sirve.
- No se puede desactivar una categoría que tiene productos activos.
- El código del producto no se puede editar.
