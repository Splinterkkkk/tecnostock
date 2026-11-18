<?php
/**
 * Encabezado común de las páginas.
 * Variables que define cada página antes de incluirlo:
 *   $titulo        título de la pestaña
 *   $menu_activo   'inicio' | 'productos' | 'categorias' | 'movimientos'
 *   $mostrar_menu  false en la pantalla de inicio de sesión
 */
$titulo       = $titulo ?? APP_NOMBRE;
$menu_activo  = $menu_activo ?? '';
$mostrar_menu = $mostrar_menu ?? true;
$usuario      = usuario_actual();

/** Íconos del menú (SVG simples). */
function icono(string $nombre): string
{
    $dibujos = [
        'inicio'      => '<rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/>',
        'productos'   => '<path d="M21 8l-9-5-9 5v8l9 5 9-5V8z"/><path d="M3 8l9 5 9-5M12 13v8"/>',
        'categorias'  => '<path d="M20.6 13.4l-7.2 7.2a2 2 0 0 1-2.8 0L3 13V3h10l7.6 7.6a2 2 0 0 1 0 2.8z"/><circle cx="7.5" cy="7.5" r="1.2"/>',
        'movimientos' => '<path d="M7 7h13l-3-3M17 17H4l3 3"/>',
    ];
    return '<svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" '
        . 'stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . ($dibujos[$nombre] ?? '') . '</svg>';
}

/** Logo: tres barras de distinto largo, como niveles de stock. */
function logo(int $tamano = 34): string
{
    return '<svg width="' . $tamano . '" height="' . $tamano . '" viewBox="0 0 34 34" aria-hidden="true">'
        . '<rect width="34" height="34" rx="6" fill="#ffc61a"/>'
        . '<rect x="8" y="8" width="18" height="4.5" rx="1" fill="#10294a"/>'
        . '<rect x="8" y="14.8" width="12" height="4.5" rx="1" fill="#10294a"/>'
        . '<rect x="8" y="21.6" width="15" height="4.5" rx="1" fill="#10294a"/></svg>';
}

function item_menu(string $clave, string $activo, string $ruta, string $texto): string
{
    $clase = ($clave === $activo) ? 'activo' : '';
    return '<li><a class="' . $clase . '" href="' . BASE_URL . $ruta . '">' . icono($clave) . e($texto) . '</a></li>';
}

/** Muestra los mensajes pendientes (éxito, error, advertencia). */
function mostrar_avisos(): void
{
    foreach (obtener_flashes() as $mensaje) {
        echo '<div class="alert aviso aviso-' . e($mensaje['tipo']) . ' alert-dismissible fade show" role="alert">'
            . e($mensaje['mensaje'])
            . '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button></div>';
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($titulo) ?> · <?= e(APP_NOMBRE) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@500;600;700&family=IBM+Plex+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= BASE_URL ?>/assets/css/estilos.css" rel="stylesheet">
</head>
<body class="<?= ($mostrar_menu && $usuario) ? 'con-menu' : 'sin-menu' ?>">

<?php if ($mostrar_menu && $usuario): ?>
<div class="app">
    <aside class="lateral">
        <div class="lateral-top">
            <a class="marca" href="<?= BASE_URL ?>/dashboard.php">
                <?= logo() ?>
                <span class="marca-nombre">Tecno<span>Stock</span></span>
            </a>
            <button class="lateral-toggle d-lg-none" type="button" data-bs-toggle="collapse"
                    data-bs-target="#menuPrincipal" aria-controls="menuPrincipal"
                    aria-expanded="false" aria-label="Abrir menú">Menú</button>
        </div>

        <div class="collapse d-lg-flex lateral-cuerpo" id="menuPrincipal">
            <ul class="menu">
                <?= item_menu('inicio', $menu_activo, '/dashboard.php', 'Inicio') ?>
                <?= item_menu('productos', $menu_activo, '/productos/index.php', 'Productos') ?>
                <?= item_menu('categorias', $menu_activo, '/categorias/index.php', 'Categorías') ?>
                <?= item_menu('movimientos', $menu_activo, '/movimientos/index.php', 'Movimientos') ?>
            </ul>

            <form method="post" action="<?= BASE_URL ?>/logout.php" class="usuario-caja">
                <?= csrf_campo() ?>
                <span class="usuario-nombre"><?= e($usuario['nombre']) ?></span>
                <span class="usuario-rol">Sesión iniciada</span>
                <button type="submit" class="btn btn-claro btn-sm">Cerrar sesión</button>
            </form>
        </div>
    </aside>

    <main class="contenido">
        <?php mostrar_avisos(); ?>
<?php endif; ?>
