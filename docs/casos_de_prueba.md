# Casos de prueba - TecnoStock

Pruebas normales, de error y de límite. "OK" significa que el resultado coincidió con lo esperado. Las capturas de las pruebas más importantes están en `docs/evidencias/` y el diagrama de la base de datos en `docs/der_base_datos.png`.

Datos de prueba (vienen en `database/tecnostock.sql`): usuario `admin@tecnostock.cl` con clave `Admin123*`, 4 categorías y 8 productos. Cable HDMI y Pendrive 64GB parten con stock bajo, y la Webcam HD (PER-003) parte desactivada.

## Base de datos

| ID | Prueba | Datos | Resultado esperado | Estado | Captura |
|---|---|---|---|---|---|
| PR-01 | Consultar stock bajo | `SELECT` con `stock_actual < stock_minimo` | 2 filas: Cable HDMI y Pendrive | OK |  |
| PR-02 | Código repetido | `INSERT` con código `AUD-001` | Error "Duplicate entry" | OK | [PR-02](evidencias/PR-02.png) |
| PR-03 | Precio negativo | `INSERT` con precio `-100` | Falla el `CHECK` | OK |  |
| PR-04 | Borrar producto con movimientos | `DELETE` del producto 1 | Falla por la clave foránea | OK | [PR-04](evidencias/PR-04.png) |

## Inicio de sesión

| ID | Prueba | Datos | Resultado esperado | Estado | Captura |
|---|---|---|---|---|---|
| PR-05 | Ingreso correcto | `admin@tecnostock.cl` y `Admin123*` | Abre el Inicio | OK |  |
| PR-06 | Clave incorrecta | Clave `mala` | "Correo o clave incorrectos" | OK | |
| PR-07 | Campos vacíos | Formulario vacío | Avisos de campo obligatorio, sin recargar | OK | |
| PR-08 | Entrar sin sesión | Abrir `dashboard.php` en incógnito | Vuelve al login | OK | |
| PR-09 | Cerrar sesión | Botón "Cerrar sesión" | Vuelve al login | Pendiente | |

## Categorías

| ID | Prueba | Datos | Resultado esperado | Estado | Captura |
|---|---|---|---|---|---|
| PR-10 | Crear categoría | Nombre `Prueba` | Aparece en la lista | OK | |
| PR-11 | Nombre repetido | `Prueba` otra vez | "Ya existe una categoría con ese nombre" | OK | |
| PR-12 | Desactivar con productos activos | Desactivar `Audio` | No lo permite y explica por qué | OK | |
| PR-13 | Desactivar sin productos | Desactivar `Prueba` | Queda inactiva | OK | |

## Productos

| ID | Prueba | Datos | Resultado esperado | Estado | Captura |
|---|---|---|---|---|---|
| PR-14 | Registrar producto | `TST-001`, precio 5000, stock 10, mínimo 3 | Se guarda y aparece en el listado | OK |  |
| PR-15 | Código repetido | `TST-001` otra vez | "Ya existe un producto con ese código" | OK | |
| PR-16 | Precio negativo | Precio `-5` | Error, no se envía | OK | |
| PR-17 | Stock negativo | Stock `-1` | Error, no se envía | OK | |
| PR-18 | Stock con decimales | Stock `1.5` | Error, no se envía | OK | |
| PR-19 | Buscar por nombre | `cable` | Solo productos con "cable" | OK | |
| PR-20 | Buscar por código | `PER-001` | Muestra ese producto | OK | |
| PR-21 | Buscar por categoría | `Audio` | Solo productos de Audio | OK | |
| PR-22 | Editar precio, descripción y categoría | Nuevos datos en `TST-001` | Se guardan; el código no se puede cambiar | OK | |
| PR-23 | Editar el stock | De 10 a 15 | Queda en 15 y se crea un ajuste (entrada de 5) | OK | |
| PR-24 | Desactivar producto | Botón "Desactivar" | Pide confirmación y queda gris | OK | |
| PR-25 | Reactivar producto | Filtro "Desactivados" y "Reactivar" | Vuelve a estar activo | OK | |

## Movimientos

| ID | Prueba | Datos | Resultado esperado | Estado | Captura |
|---|---|---|---|---|---|
| PR-26 | Entrada | 5 unidades | El stock sube 5 | OK | |
| PR-27 | Salida | 2 unidades | El stock baja 2 | OK | |
| PR-28 | Salida mayor al stock | Más unidades de las que hay | "Stock insuficiente", el stock no cambia | OK | [PR-28](evidencias/PR-28.png) |
| PR-29 | Cantidad inválida | `0` y `-3` | Error, no se registra | OK | |
| PR-30 | Alerta de stock bajo | Salida que deja el stock bajo el mínimo | Aviso amarillo de stock bajo | OK | [PR-30](evidencias/PR-30.png) |
| PR-31 | Historial y filtros | Filtrar por producto y tipo | Muestra solo lo filtrado | OK | [PR-31](evidencias/PR-31.png) |
| PR-32 | Producto desactivado | Abrir el formulario de movimientos | No aparece en la lista | OK | |

## Límites y otros errores

| ID | Prueba | Datos | Resultado esperado | Estado | Captura |
|---|---|---|---|---|---|
| PR-33 | Salida igual al stock | Stock 10, salida de 10 | Se permite, queda en 0 | Pendiente | [PR-33](evidencias/PR-33.png) |
| PR-34 | Stock igual al mínimo | Pendrive con stock 10 y mínimo 10 | No sale en la alerta (solo si es menor) | Pendiente |  |
| PR-35 | Precio en cero | Precio `0` | Se guarda | Pendiente | |
| PR-36 | Código con símbolos | `AB #1` | Lo rechaza | Pendiente | |
| PR-37 | Búsqueda sin resultados | `zzzz` | "No se encontraron productos." | Pendiente | |
| PR-38 | Texto con HTML | Nombre `<b>Prueba</b>` | Se ve como texto, sin negrita | Pendiente |  |
| PR-39 | Base de datos apagada | Detener MySQL y abrir Productos | Mensaje "No se pudo conectar a la base de datos..." | Pendiente | [PR-39](evidencias/PR-39.png) |

## Calidad del código

- Todas las consultas con datos del usuario usan PDO con parámetros.
- Las validaciones se hacen en JavaScript (`assets/js/validaciones.js`) y se repiten en PHP (`includes/funciones.php`).
- Los errores de base de datos se registran y el usuario ve un mensaje claro (bloques `try / catch`).
- Las claves se guardan con hash y se comprueban con `password_verify`.
- Los formularios llevan token CSRF y los textos se escapan antes de mostrarse.
- Cada avance quedó en un commit y una versión (tag) de GitHub.
