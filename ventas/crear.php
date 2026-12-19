<?php
/**
 * Registro de una nueva venta.
 *
 * La venta se guarda dentro de una transacción: si algún producto no tiene
 * stock suficiente, no se inserta nada y el stock queda intacto.
 */

require_once __DIR__ . '/../config/conexion.php';
require_once __DIR__ . '/../includes/funciones.php';

$pdo = conexion();

$clientes = $pdo->query(
    'SELECT cliente_id, nombre, apellido FROM clientes ORDER BY nombre, apellido'
)->fetchAll();

$productos = $pdo->query(
    'SELECT producto_id, nombre, precio, stock FROM productos WHERE stock > 0 ORDER BY nombre'
)->fetchAll();

$errores = [];
$clienteSeleccionado = '';
$cantidadesPost = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $clienteSeleccionado = trim($_POST['cliente_id'] ?? '');
    $clienteId = filter_var($clienteSeleccionado, FILTER_VALIDATE_INT);
    $cantidadesPost = $_POST['cantidades'] ?? [];

    if (!$clienteId) {
        $errores[] = 'Selecciona un cliente.';
    } else {
        $sentencia = $pdo->prepare('SELECT COUNT(*) FROM clientes WHERE cliente_id = :id');
        $sentencia->execute(['id' => $clienteId]);

        if ((int) $sentencia->fetchColumn() === 0) {
            $errores[] = 'El cliente seleccionado no existe.';
        }
    }

    // Solo se toman en cuenta los productos mostrados en el formulario
    $lineas = [];

    foreach ($productos as $producto) {
        $productoId = (int) $producto['producto_id'];
        $cantidad = filter_var($cantidadesPost[$productoId] ?? 0, FILTER_VALIDATE_INT);

        if ($cantidad === false || $cantidad < 0) {
            $errores[] = 'La cantidad de "' . $producto['nombre'] . '" no es válida.';
            continue;
        }

        if ($cantidad > 0) {
            $lineas[$productoId] = $cantidad;
        }
    }

    if (empty($lineas)) {
        $errores[] = 'Agrega al menos un producto a la venta.';
    }

    if (empty($errores)) {
        try {
            $pdo->beginTransaction();

            $consultaProducto = $pdo->prepare(
                'SELECT nombre, precio, stock FROM productos WHERE producto_id = :id FOR UPDATE'
            );

            $detalle = [];
            $total = 0.0;

            foreach ($lineas as $productoId => $cantidad) {
                $consultaProducto->execute(['id' => $productoId]);
                $producto = $consultaProducto->fetch();

                if (!$producto) {
                    throw new RuntimeException('Uno de los productos seleccionados ya no existe.');
                }

                if ((int) $producto['stock'] < $cantidad) {
                    throw new RuntimeException(
                        'Stock insuficiente para "' . $producto['nombre'] . '". Disponible: ' . (int) $producto['stock'] . '.'
                    );
                }

                $subtotal = round((float) $producto['precio'] * $cantidad, 2);
                $total += $subtotal;

                $detalle[] = [
                    'producto_id'     => $productoId,
                    'cantidad'        => $cantidad,
                    'precio_unitario' => $producto['precio'],
                    'subtotal'        => $subtotal,
                ];
            }

            $total = round($total, 2);

            $sentencia = $pdo->prepare(
                'INSERT INTO ventas (cliente_id, total) VALUES (:cliente, :total) RETURNING venta_id'
            );
            $sentencia->execute(['cliente' => $clienteId, 'total' => $total]);
            $ventaId = (int) $sentencia->fetchColumn();

            $insertarDetalle = $pdo->prepare(
                'INSERT INTO detalle_ventas (venta_id, producto_id, cantidad, precio_unitario, subtotal)
                 VALUES (:venta, :producto, :cantidad, :precio, :subtotal)'
            );
            $actualizarStock = $pdo->prepare(
                'UPDATE productos SET stock = stock - :cantidad WHERE producto_id = :producto'
            );

            foreach ($detalle as $linea) {
                $insertarDetalle->execute([
                    'venta'    => $ventaId,
                    'producto' => $linea['producto_id'],
                    'cantidad' => $linea['cantidad'],
                    'precio'   => $linea['precio_unitario'],
                    'subtotal' => $linea['subtotal'],
                ]);

                $actualizarStock->execute([
                    'cantidad' => $linea['cantidad'],
                    'producto' => $linea['producto_id'],
                ]);
            }

            $pdo->commit();

            mensaje('exito', 'Venta #' . $ventaId . ' registrada correctamente.');
            redirigir('/ventas/ver.php?id=' . $ventaId);
        } catch (RuntimeException $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            $errores[] = $e->getMessage();
        } catch (PDOException $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            $errores[] = 'No se pudo registrar la venta. Intenta nuevamente.';
        }
    }
}

$titulo  = 'Nueva venta';
$seccion = 'ventas';
require __DIR__ . '/../includes/cabecera.php';
?>

<h1>Nueva venta</h1>
<p class="subtitulo">Selecciona el cliente y las cantidades de cada producto.</p>

<?php foreach ($errores as $error): ?>
    <div class="aviso aviso-error"><?= e($error) ?></div>
<?php endforeach; ?>

<?php if (empty($clientes)): ?>
    <div class="aviso aviso-aviso">
        No hay clientes registrados. <a href="/clientes/crear.php">Registra uno primero</a>.
    </div>
<?php elseif (empty($productos)): ?>
    <div class="aviso aviso-aviso">
        No hay productos con stock disponible. <a href="/productos/crear.php">Registra uno primero</a>.
    </div>
<?php else: ?>
    <form method="post" action="/ventas/crear.php" class="formulario formulario-ancho">
        <div class="campo">
            <label for="cliente_id">Cliente</label>
            <select id="cliente_id" name="cliente_id" required>
                <option value="">Selecciona un cliente</option>
                <?php foreach ($clientes as $cliente): ?>
                    <option value="<?= (int) $cliente['cliente_id'] ?>"
                        <?= (string) $cliente['cliente_id'] === $clienteSeleccionado ? 'selected' : '' ?>>
                        <?= e($cliente['nombre'] . ' ' . $cliente['apellido']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="tabla-contenedor">
            <table class="tabla">
                <thead>
                    <tr>
                        <th>Producto</th>
                        <th>Precio</th>
                        <th>Stock</th>
                        <th>Cantidad</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($productos as $producto): ?>
                        <?php $pid = (int) $producto['producto_id']; ?>
                        <tr>
                            <td><?= e($producto['nombre']) ?></td>
                            <td><?= formatear_precio($producto['precio']) ?></td>
                            <td><?= (int) $producto['stock'] ?></td>
                            <td>
                                <input type="number" name="cantidades[<?= $pid ?>]"
                                       min="0" max="<?= (int) $producto['stock'] ?>" step="1"
                                       value="<?= (int) ($cantidadesPost[$pid] ?? 0) ?>">
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <p class="ayuda">Deja la cantidad en 0 para no incluir el producto.</p>

        <button type="submit" class="boton">Registrar venta</button>
        <a class="boton boton-secundario" href="/ventas/index.php">Cancelar</a>
    </form>
<?php endif; ?>

<?php require __DIR__ . '/../includes/pie.php';
