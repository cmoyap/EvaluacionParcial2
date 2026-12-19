<?php
/**
 * Panel principal del sistema.
 */

require_once __DIR__ . '/config/conexion.php';
require_once __DIR__ . '/includes/funciones.php';

$pdo = conexion();

$resumen = $pdo->query(
    'SELECT
        (SELECT COUNT(*) FROM productos) AS productos,
        (SELECT COUNT(*) FROM clientes) AS clientes,
        (SELECT COUNT(*) FROM ventas) AS ventas,
        (SELECT COALESCE(SUM(total), 0) FROM ventas) AS monto_total'
)->fetch();

$stockBajo = $pdo->query(
    'SELECT producto_id, nombre, stock
       FROM productos
      WHERE stock <= 5
      ORDER BY stock, nombre'
)->fetchAll();

$ultimasVentas = $pdo->query(
    'SELECT v.venta_id, v.fecha, v.total, c.nombre, c.apellido
       FROM ventas v
       JOIN clientes c ON c.cliente_id = v.cliente_id
      ORDER BY v.fecha DESC, v.venta_id DESC
      LIMIT 5'
)->fetchAll();

$titulo  = 'Inicio';
$seccion = 'inicio';
require __DIR__ . '/includes/cabecera.php';
?>

<h1>Panel principal</h1>
<p class="subtitulo">Resumen general del sistema de gestión de ventas.</p>

<div class="tarjetas">
    <div class="tarjeta">
        <span class="numero"><?= (int) $resumen['productos'] ?></span>
        <span class="etiqueta">Productos registrados</span>
    </div>
    <div class="tarjeta">
        <span class="numero"><?= (int) $resumen['clientes'] ?></span>
        <span class="etiqueta">Clientes registrados</span>
    </div>
    <div class="tarjeta">
        <span class="numero"><?= (int) $resumen['ventas'] ?></span>
        <span class="etiqueta">Ventas realizadas</span>
    </div>
    <div class="tarjeta">
        <span class="numero"><?= formatear_precio($resumen['monto_total']) ?></span>
        <span class="etiqueta">Monto total vendido</span>
    </div>
</div>

<div class="dos-columnas">
    <section>
        <h2>Últimas ventas</h2>

        <?php if (empty($ultimasVentas)): ?>
            <div class="vacio">
                <p>Aún no hay ventas registradas.</p>
                <a class="boton" href="/ventas/crear.php">Registrar una venta</a>
            </div>
        <?php else: ?>
            <div class="tabla-contenedor">
                <table class="tabla">
                    <thead>
                        <tr>
                            <th>N°</th>
                            <th>Cliente</th>
                            <th>Fecha</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($ultimasVentas as $venta): ?>
                            <tr>
                                <td>
                                    <a href="/ventas/ver.php?id=<?= (int) $venta['venta_id'] ?>">
                                        #<?= (int) $venta['venta_id'] ?>
                                    </a>
                                </td>
                                <td><?= e($venta['nombre'] . ' ' . $venta['apellido']) ?></td>
                                <td><?= date('d/m/Y', strtotime($venta['fecha'])) ?></td>
                                <td><?= formatear_precio($venta['total']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>

    <section>
        <h2>Productos con stock bajo</h2>

        <?php if (empty($stockBajo)): ?>
            <div class="vacio">
                <p>Todo el inventario tiene stock suficiente.</p>
            </div>
        <?php else: ?>
            <div class="tabla-contenedor">
                <table class="tabla">
                    <thead>
                        <tr>
                            <th>Producto</th>
                            <th>Stock</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($stockBajo as $producto): ?>
                            <tr>
                                <td><?= e($producto['nombre']) ?></td>
                                <td><?= (int) $producto['stock'] ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>
</div>

<?php require __DIR__ . '/includes/pie.php';
