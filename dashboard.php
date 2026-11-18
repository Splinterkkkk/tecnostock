<?php
/**
 * Pantalla de inicio: resumen del inventario y alerta de stock bajo.
 */
require_once __DIR__ . '/includes/init.php';
require_once __DIR__ . '/includes/inventario.php';
requerir_login();

$pdo = conectar();

$totalActivos = (int) $pdo->query('SELECT COUNT(*) FROM producto WHERE estado = 1')->fetchColumn();
$stockBajo    = productos_stock_bajo($pdo);

$st = $pdo->prepare('SELECT COUNT(*) FROM movimiento WHERE fecha_hora >= :hoy');
$st->execute([':hoy' => date('Y-m-d 00:00:00')]);
$movimientosHoy = (int) $st->fetchColumn();

$titulo      = 'Inicio';
$menu_activo = 'inicio';
require __DIR__ . '/includes/header.php';
?>

<header class="cabecera">
    <h1>Inicio</h1>
    <div class="cabecera-acciones">
        <a class="btn btn-marca" href="<?= BASE_URL ?>/productos/crear.php">+ Nuevo producto</a>
        <a class="btn btn-linea" href="<?= BASE_URL ?>/productos/index.php">Ver productos</a>
        <a class="btn btn-linea" href="<?= BASE_URL ?>/movimientos/registrar.php">Registrar entrada / salida</a>
    </div>
</header>

<?php if ($stockBajo): ?>
    <section>
        <div class="reponer-titulo" role="alert">
            <strong>Alerta de stock bajo:</strong>
            <?= count($stockBajo) ?> producto(s) tienen menos unidades que su stock mínimo.
        </div>
        <ul class="lista-reponer">
            <?php foreach ($stockBajo as $p): ?>
                <li>
                    <span class="tag-stock bajo"><b><?= (int) $p['stock_actual'] ?></b><i>mín. <?= (int) $p['stock_minimo'] ?></i></span>
                    <div class="detalle">
                        <strong><?= e($p['nombre']) ?></strong>
                        <span><?= e($p['codigo']) ?></span>
                    </div>
                    <a class="btn btn-marca btn-sm"
                       href="<?= BASE_URL ?>/movimientos/registrar.php?id_producto=<?= (int) $p['id_producto'] ?>&tipo=ENTRADA">
                        Registrar entrada
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </section>
<?php else: ?>
    <div class="aviso aviso-success" role="alert">Todos los productos activos están sobre su stock mínimo.</div>
<?php endif; ?>

<dl class="resumen">
    <div><dt>Productos activos</dt><dd><?= $totalActivos ?></dd></div>
    <div><dt>Productos con stock bajo</dt><dd class="<?= $stockBajo ? 'alerta' : '' ?>"><?= count($stockBajo) ?></dd></div>
    <div><dt>Movimientos de hoy</dt><dd><?= $movimientosHoy ?></dd></div>
</dl>

<?php require __DIR__ . '/includes/footer.php'; ?>
