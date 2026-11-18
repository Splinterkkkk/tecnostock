<?php
/**
 * Historial de movimientos (entradas y salidas), con filtros por producto y tipo.
 */
require_once __DIR__ . '/../includes/init.php';
requerir_login();

$pdo = conectar();

$idProducto = limpiar($_GET['id_producto'] ?? '');
$tipo       = limpiar($_GET['tipo'] ?? '');
if (!in_array($tipo, ['ENTRADA', 'SALIDA'], true)) {
    $tipo = '';
}

$sql = 'SELECT m.id_movimiento, m.fecha_hora, m.tipo, m.cantidad, m.observacion,
               p.codigo, p.nombre AS producto, u.nombre AS usuario
        FROM movimiento m
        INNER JOIN producto p ON p.id_producto = m.id_producto
        INNER JOIN usuario  u ON u.id_usuario  = m.id_usuario
        WHERE 1 = 1';
$parametros = [];

if ($idProducto !== '' && es_entero_no_negativo($idProducto)) {
    $sql .= ' AND m.id_producto = :producto';
    $parametros[':producto'] = (int) $idProducto;
}
if ($tipo !== '') {
    $sql .= ' AND m.tipo = :tipo';
    $parametros[':tipo'] = $tipo;
}
$sql .= ' ORDER BY m.fecha_hora DESC, m.id_movimiento DESC LIMIT 200';

$st = $pdo->prepare($sql);
$st->execute($parametros);
$movimientos = $st->fetchAll();

$productos = $pdo->query('SELECT id_producto, codigo, nombre FROM producto ORDER BY nombre')->fetchAll();

$titulo      = 'Movimientos';
$menu_activo = 'movimientos';
require __DIR__ . '/../includes/header.php';
?>

<header class="cabecera">
    <h1>Movimientos de inventario</h1>
    <div class="cabecera-acciones">
        <a class="btn btn-marca" href="<?= BASE_URL ?>/movimientos/registrar.php">+ Registrar entrada / salida</a>
    </div>
</header>

<form method="get" class="filtros">
    <div class="campo">
        <label for="id_producto" class="form-label">Producto</label>
        <select id="id_producto" name="id_producto" class="form-select">
            <option value="">Todos</option>
            <?php foreach ($productos as $p): ?>
                <option value="<?= (int) $p['id_producto'] ?>"
                    <?= (string) $idProducto === (string) $p['id_producto'] ? 'selected' : '' ?>>
                    <?= e($p['codigo'] . ' · ' . $p['nombre']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="campo-corto">
        <label for="tipo" class="form-label">Tipo</label>
        <select id="tipo" name="tipo" class="form-select">
            <option value="">Todos</option>
            <option value="ENTRADA" <?= $tipo === 'ENTRADA' ? 'selected' : '' ?>>Entradas</option>
            <option value="SALIDA"  <?= $tipo === 'SALIDA' ? 'selected' : '' ?>>Salidas</option>
        </select>
    </div>
    <div class="botones">
        <button type="submit" class="btn btn-marca">Filtrar</button>
        <a href="<?= BASE_URL ?>/movimientos/index.php" class="btn btn-linea">Limpiar</a>
    </div>
</form>

<div class="hoja">
    <div class="tabla-scroll">
        <table class="tabla">
            <thead>
                <tr>
                    <th>Fecha y hora</th>
                    <th>Producto</th>
                    <th>Tipo</th>
                    <th class="der">Cantidad</th>
                    <th>Observación</th>
                    <th>Usuario</th>
                </tr>
            </thead>
            <tbody>
            <?php if (!$movimientos): ?>
                <tr><td colspan="6" class="vacio">No hay movimientos para mostrar.</td></tr>
            <?php endif; ?>
            <?php foreach ($movimientos as $m): $entrada = $m['tipo'] === 'ENTRADA'; ?>
                <tr>
                    <td class="text-nowrap"><?= e(fmt_fecha($m['fecha_hora'])) ?></td>
                    <td><?= e($m['codigo'] . ' · ' . $m['producto']) ?></td>
                    <td><span class="tipo <?= $entrada ? 'tipo-entrada' : 'tipo-salida' ?>"><?= $entrada ? 'Entrada' : 'Salida' ?></span></td>
                    <td class="der cant"><?= $entrada ? '+' : '−' ?><?= (int) $m['cantidad'] ?></td>
                    <td><?= e($m['observacion']) ?></td>
                    <td><?= e($m['usuario']) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<p class="pie-tabla">
    <?= count($movimientos) ?> movimiento(s) mostrado(s) (máximo 200, los más recientes primero).
</p>

<?php require __DIR__ . '/../includes/footer.php'; ?>
