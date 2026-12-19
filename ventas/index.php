<?php
/**
 * Historial de ventas.
 */

require_once __DIR__ . '/../config/conexion.php';
require_once __DIR__ . '/../includes/funciones.php';

$resumen = conexion()
    ->query('SELECT COUNT(*) AS total_ventas, COALESCE(SUM(total), 0) AS monto_total FROM ventas')
    ->fetch();

$ventas = conexion()->query(
    'SELECT v.venta_id, v.fecha, v.total, c.nombre, c.apellido,
            COALESCE(SUM(d.cantidad), 0) AS articulos
       FROM ventas v
       JOIN clientes c ON c.cliente_id = v.cliente_id
       LEFT JOIN detalle_ventas d ON d.venta_id = v.venta_id
      GROUP BY v.venta_id, v.fecha, v.total, c.nombre, c.apellido
      ORDER BY v.fecha DESC, v.venta_id DESC'
)->fetchAll();

$titulo  = 'Ventas';
$seccion = 'ventas';
require __DIR__ . '/../includes/cabecera.php';
?>

<div class="acciones">
    <div>
        <h1>Ventas</h1>
        <p class="subtitulo">Historial de ventas registradas en el sistema.</p>
    </div>
    <a class="boton" href="/ventas/crear.php">Nueva venta</a>
</div>

<div class="tarjetas">
    <div class="tarjeta">
        <span class="numero"><?= (int) $resumen['total_ventas'] ?></span>
        <span class="etiqueta">Ventas registradas</span>
    </div>
    <div class="tarjeta">
        <span class="numero"><?= formatear_precio($resumen['monto_total']) ?></span>
        <span class="etiqueta">Monto total vendido</span>
    </div>
</div>

<?php if (empty($ventas)): ?>
    <div class="vacio">
        <p>Todavía no hay ventas registradas.</p>
        <a class="boton" href="/ventas/crear.php">Registrar la primera</a>
    </div>
<?php else: ?>
    <div class="tabla-contenedor">
        <table class="tabla">
            <thead>
                <tr>
                    <th>N°</th>
                    <th>Cliente</th>
                    <th>Fecha</th>
                    <th>Artículos</th>
                    <th>Total</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($ventas as $venta): ?>
                    <tr>
                        <td><?= (int) $venta['venta_id'] ?></td>
                        <td><?= e($venta['nombre'] . ' ' . $venta['apellido']) ?></td>
                        <td><?= date('d/m/Y H:i', strtotime($venta['fecha'])) ?></td>
                        <td><?= (int) $venta['articulos'] ?></td>
                        <td><?= formatear_precio($venta['total']) ?></td>
                        <td>
                            <a class="boton boton-secundario boton-pequeno"
                               href="/ventas/ver.php?id=<?= (int) $venta['venta_id'] ?>">Ver detalle</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?php require __DIR__ . '/../includes/pie.php';
