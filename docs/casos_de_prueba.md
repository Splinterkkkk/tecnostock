# Casos de prueba - TecnoStock

Pruebas normales, de error y de límite. "OK" significa que el resultado coincidió con lo esperado. Las capturas de las pruebas más importantes están en `docs/evidencias/` y el diagrama de la base de datos en `docs/der_base_datos.png`.

Datos de prueba (vienen en `database/tecnostock.sql`): usuario `admin@tecnostock.cl` con clave `Admin123*`, 4 categorías y 8 productos. Cable HDMI y Pendrive 64GB parten con stock bajo, y la Webcam HD (PER-003) parte desactivada.

| ID | Prueba | Datos | Resultado esperado | Estado | Captura |
| --- | --- | --- | --- | --- | --- |
| PR-01 | Iniciar sesión | Con `admin@tecnostock.cl` y `Admin123*`; luego con clave `mala` | Con los datos correctos abre el Inicio; con la clave incorrecta muestra "Correo o clave incorrectos" | OK | [PR-01](evidencias/PR-01.png) |
| PR-02 | Cerrar sesión y entrar sin sesión | Botón "Cerrar sesión"; luego abrir `dashboard.php` | Vuelve al login en ambos casos | OK | 
| PR-03 | Registrar un producto | `TST-001`, precio 5000, stock 10, mínimo 3 | Se guarda y aparece en el listado | OK | 
| PR-04 | Buscar productos | `cable`, `PER-001` y `Audio` | Busca por nombre, por código y por categoría | OK | 
| PR-05 | Editar un producto | Cambiar precio, descripción, categoría y stock (de 10 a 15) de `TST-001` | Se guardan los cambios, el código no se puede editar y el cambio de stock queda como movimiento de ajuste | OK | [PR-05](evidencias/PR-05.png) |
| PR-06 | Desactivar un producto | Botón "Desactivar" en `TST-001` | Pide confirmación, queda en gris y ya no aparece en la lista de movimientos | OK | 
| PR-07 | Entrada y salida de stock | Entrada de 5 y salida de 7; luego revisar el historial | El stock sube 5 y baja 2, y el historial muestra fecha, usuario y cantidad | OK | [PR-07](evidencias/PR-07.png) |
| PR-08 | Valores no válidos | Precio `-5`, stock `-1`, y cantidad `0` y `-3` | Cada uno muestra un error y no se guarda | OK | [PR-08](evidencias/PR-08.png) |
| PR-09 | Salida mayor al stock | Sacar más unidades de las que hay | "Stock insuficiente" y el stock no cambia | OK | [PR-09](evidencias/PR-09.png) |
| PR-10 | Alerta de stock bajo | Salida que deje un producto bajo su mínimo; luego dejar un producto con stock igual al mínimo | Aparece el aviso de stock bajo; con stock igual al mínimo no hay alerta | OK | [PR-10](evidencias/PR-10.png) |
| PR-11 | Salida igual al stock total | Stock 10 y salida de 10 | Se permite y el stock queda en 0 | OK | [PR-11](evidencias/PR-11.png) |
| PR-12 | Código repetido (base de datos) | `INSERT` con código `AUD-001` en phpMyAdmin | Error "Duplicate entry" | OK | [PR-12](evidencias/PR-12.png) |
| PR-13 | Borrar producto con movimientos (base de datos) | `DELETE` del producto 1 en phpMyAdmin | Falla por la clave foránea | OK | [PR-13](evidencias/PR-13.png) |
| PR-14 | Categorías | Crear `Prueba`; intentar desactivar `Audio` | Se crea la categoría y no deja desactivar una con productos activos | OK | 
| PR-15 | Base de datos apagada | Detener MySQL en XAMPP y abrir Productos | Mensaje "No se pudo conectar a la base de datos..." | OK | [PR-15](evidencias/PR-15.png) |


## Calidad del código

- Todas las consultas con datos del usuario usan PDO con parámetros.
- Las validaciones se hacen en JavaScript (`assets/js/validaciones.js`) y se repiten en PHP (`includes/funciones.php`).
- Los errores de base de datos se registran y el usuario ve un mensaje claro (bloques `try / catch`).
- Las claves se guardan con hash y se comprueban con `password_verify`.
- Los formularios llevan token CSRF y los textos se escapan antes de mostrarse.
