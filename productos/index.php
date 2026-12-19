<?php
/**
 * Listado de productos.
 */

require_once __DIR__ . '/../config/conexion.php';
require_once __DIR__ . '/../includes/funciones.php';

$productos = conexion()
    ->query('SELECT producto_id, nombre, descripcion, precio, stock FROM productos ORDER BY producto_id')
    ->fetchAll();

$titulo  = 'Productos';
$seccion = 'productos';
require __DIR__ . '/../includes/cabecera.php';
?>

<div class="acciones">
    <div>
        <h1>Productos</h1>
        <p class="subtitulo">Catálogo de productos con su precio y stock disponible.</p>
    </div>
    <a class="boton" href="/productos/crear.php">Nuevo producto</a>
</div>

<?php if (empty($productos)): ?>
    <div class="vacio">
        <p>No hay productos registrados.</p>
        <a class="boton" href="/productos/crear.php">Registrar el primero</a>
    </div>
<?php else: ?>
    <div class="tabla-contenedor">
        <table class="tabla">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Descripción</th>
                    <th>Precio</th>
                    <th>Stock</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($productos as $producto): ?>
                    <tr>
                        <td><?= (int) $producto['producto_id'] ?></td>
                        <td><?= e($producto['nombre']) ?></td>
                        <td><?= e($producto['descripcion']) ?: '—' ?></td>
                        <td><?= formatear_precio($producto['precio']) ?></td>
                        <td><?= (int) $producto['stock'] ?></td>
                        <td>
                            <div class="tabla-acciones">
                                <a class="boton boton-secundario boton-pequeno"
                                   href="/productos/editar.php?id=<?= (int) $producto['producto_id'] ?>">Editar</a>
                                <form method="post" action="/productos/eliminar.php"
                                      onsubmit="return confirm('¿Eliminar este producto?');">
                                    <input type="hidden" name="producto_id" value="<?= (int) $producto['producto_id'] ?>">
                                    <button type="submit" class="boton boton-peligro boton-pequeno">Eliminar</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?php require __DIR__ . '/../includes/pie.php';
