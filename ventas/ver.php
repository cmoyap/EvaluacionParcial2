<?php
/**
 * Detalle de una venta.
 */

require_once __DIR__ . '/../config/conexion.php';
require_once __DIR__ . '/../includes/funciones.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    mensaje('error', 'Venta no válida.');
    redirigir('/ventas/index.php');
}

$sentencia = conexion()->prepare(
    'SELECT v.venta_id, v.fecha, v.total, c.nombre, c.apellido, c.email
       FROM ventas v
       JOIN clientes c ON c.cliente_id = v.cliente_id
      WHERE v.venta_id = :id'
);
$sentencia->execute(['id' => $id]);
$venta = $sentencia->fetch();

if (!$venta) {
    mensaje('error', 'La venta no existe.');
    redirigir('/ventas/index.php');
}

$sentencia = conexion()->prepare(
    'SELECT d.cantidad, d.precio_unitario, d.subtotal, p.nombre
       FROM detalle_ventas d
       JOIN productos p ON p.producto_id = d.producto_id
      WHERE d.venta_id = :id
      ORDER BY d.detalle_id'
);
$sentencia->execute(['id' => $id]);
$detalle = $sentencia->fetchAll();

$titulo  = 'Venta #' . (int) $venta['venta_id'];
$seccion = 'ventas';
require __DIR__ . '/../includes/cabecera.php';
?>

<div class="acciones">
    <div>
        <h1>Venta #<?= (int) $venta['venta_id'] ?></h1>
        <p class="subtitulo">
            <?= date('d/m/Y H:i', strtotime($venta['fecha'])) ?> ·
            Cliente: <?= e($venta['nombre'] . ' ' . $venta['apellido']) ?> (<?= e($venta['email']) ?>)
        </p>
    </div>
    <a class="boton" href="/ventas/crear.php">Nueva venta</a>
</div>

<div class="tabla-contenedor">
    <table class="tabla">
        <thead>
            <tr>
                <th>Producto</th>
                <th>Precio unitario</th>
                <th>Cantidad</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($detalle as $linea): ?>
                <tr>
                    <td><?= e($linea['nombre']) ?></td>
                    <td><?= formatear_precio($linea['precio_unitario']) ?></td>
                    <td><?= (int) $linea['cantidad'] ?></td>
                    <td><?= formatear_precio($linea['subtotal']) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr>
                <td colspan="3">Total</td>
                <td><?= formatear_precio($venta['total']) ?></td>
            </tr>
        </tfoot>
    </table>
</div>

<p>
    <a class="boton boton-secundario" href="/ventas/index.php">Volver al historial</a>
</p>

<?php require __DIR__ . '/../includes/pie.php';
