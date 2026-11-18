<?php
/**
 * Listado de productos con búsqueda por nombre, código o categoría.
 * Los productos con stock bajo se resaltan en rojo.
 */
require_once __DIR__ . '/../includes/init.php';
requerir_login();

$pdo = conectar();

$q      = limpiar($_GET['q'] ?? '');
$estado = limpiar($_GET['estado'] ?? 'todos');
if (!in_array($estado, ['todos', 'activos', 'desactivados'], true)) {
    $estado = 'todos';
}

$sql = 'SELECT p.id_producto, p.codigo, p.nombre, p.precio, p.stock_actual, p.stock_minimo, p.estado,
               c.nombre AS categoria
        FROM producto p
        INNER JOIN categoria c ON c.id_categoria = p.id_categoria
        WHERE 1 = 1';
$parametros = [];

if ($q !== '') {
    // Se escapan % y _ para que se busquen como texto normal.
    $like = '%' . str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $q) . '%';
    $sql .= " AND (p.nombre LIKE :q1 ESCAPE '!' OR p.codigo LIKE :q2 ESCAPE '!' OR c.nombre LIKE :q3 ESCAPE '!')";
    $parametros[':q1'] = $like;
    $parametros[':q2'] = $like;
    $parametros[':q3'] = $like;
}
if ($estado === 'activos') {
    $sql .= ' AND p.estado = 1';
} elseif ($estado === 'desactivados') {
    $sql .= ' AND p.estado = 0';
}
$sql .= ' ORDER BY p.nombre';

$st = $pdo->prepare($sql);
$st->execute($parametros);
$productos = $st->fetchAll();

$titulo      = 'Productos';
$menu_activo = 'productos';
require __DIR__ . '/../includes/header.php';
?>

<header class="cabecera">
    <h1>Productos</h1>
    <div class="cabecera-acciones">
        <a class="btn btn-marca" href="<?= BASE_URL ?>/productos/crear.php">+ Nuevo producto</a>
    </div>
</header>

<form method="get" class="filtros">
    <div class="campo">
        <label for="q" class="form-label">Buscar</label>
        <input type="search" id="q" name="q" class="form-control" value="<?= e($q) ?>"
               placeholder="Nombre, código o categoría">
    </div>
    <div class="campo-corto">
        <label for="estado" class="form-label">Estado</label>
        <select id="estado" name="estado" class="form-select">
            <option value="todos"        <?= $estado === 'todos' ? 'selected' : '' ?>>Todos</option>
            <option value="activos"      <?= $estado === 'activos' ? 'selected' : '' ?>>Activos</option>
            <option value="desactivados" <?= $estado === 'desactivados' ? 'selected' : '' ?>>Desactivados</option>
        </select>
    </div>
    <div class="botones">
        <button type="submit" class="btn btn-marca">Buscar</button>
        <a href="<?= BASE_URL ?>/productos/index.php" class="btn btn-linea">Limpiar</a>
    </div>
</form>

<div class="hoja">
    <div class="tabla-scroll">
        <table class="tabla">
            <thead>
                <tr>
                    <th>Código</th>
                    <th>Nombre</th>
                    <th>Categoría</th>
                    <th class="der">Precio</th>
                    <th>Stock</th>
                    <th>Estado</th>
                    <th class="der">Acciones</th>
                </tr>
            </thead>
            <tbody>
            <?php if (!$productos): ?>
                <tr><td colspan="7" class="vacio">No se encontraron productos.</td></tr>
            <?php endif; ?>

            <?php foreach ($productos as $p):
                $activo    = (int) $p['estado'] === 1;
                $stockBajo = $activo && (int) $p['stock_actual'] < (int) $p['stock_minimo'];
                $clase     = !$activo ? 'fila-off' : ($stockBajo ? 'fila-bajo' : '');
                $claseTag  = !$activo ? 'apagado' : ($stockBajo ? 'bajo' : '');
            ?>
                <tr class="<?= $clase ?>">
                    <td><span class="codigo"><?= e($p['codigo']) ?></span></td>
                    <td><?= e($p['nombre']) ?></td>
                    <td><?= e($p['categoria']) ?></td>
                    <td class="der"><?= e(fmt_precio($p['precio'])) ?></td>
                    <td><span class="tag-stock <?= $claseTag ?>"><b><?= (int) $p['stock_actual'] ?></b><i>mín. <?= (int) $p['stock_minimo'] ?></i></span></td>
                    <td>
                        <?php if (!$activo): ?>
                            <span class="estado estado-off">Desactivado</span>
                        <?php elseif ($stockBajo): ?>
                            <span class="estado estado-bajo">Stock bajo</span>
                        <?php else: ?>
                            <span class="estado">Activo</span>
                        <?php endif; ?>
                    </td>
                    <td class="der text-nowrap">
                        <?php if ($activo): ?>
                            <a class="btn btn-sm btn-linea"
                               href="<?= BASE_URL ?>/movimientos/registrar.php?id_producto=<?= (int) $p['id_producto'] ?>">Movimiento</a>
                            <a class="btn btn-sm btn-linea"
                               href="<?= BASE_URL ?>/productos/editar.php?id=<?= (int) $p['id_producto'] ?>">Editar</a>
                            <form method="post" action="<?= BASE_URL ?>/productos/estado.php" class="d-inline"
                                  data-confirmar="¿Desactivar el producto «<?= e($p['nombre']) ?>»? Ya no admitirá movimientos.">
                                <?= csrf_campo() ?>
                                <input type="hidden" name="id" value="<?= (int) $p['id_producto'] ?>">
                                <input type="hidden" name="accion" value="desactivar">
                                <button type="submit" class="btn btn-sm btn-riesgo">Desactivar</button>
                            </form>
                        <?php else: ?>
                            <form method="post" action="<?= BASE_URL ?>/productos/estado.php" class="d-inline">
                                <?= csrf_campo() ?>
                                <input type="hidden" name="id" value="<?= (int) $p['id_producto'] ?>">
                                <input type="hidden" name="accion" value="activar">
                                <button type="submit" class="btn btn-sm btn-linea">Reactivar</button>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<p class="pie-tabla"><?= count($productos) ?> producto(s) mostrado(s).</p>

<?php require __DIR__ . '/../includes/footer.php'; ?>
