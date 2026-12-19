<?php
/**
 * Edición de un producto existente.
 */

require_once __DIR__ . '/../config/conexion.php';
require_once __DIR__ . '/../includes/funciones.php';

$id = filter_input(INPUT_POST, 'producto_id', FILTER_VALIDATE_INT)
    ?: filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    mensaje('error', 'Producto no válido.');
    redirigir('/productos/index.php');
}

$sentencia = conexion()->prepare(
    'SELECT producto_id, nombre, descripcion, precio, stock FROM productos WHERE producto_id = :id'
);
$sentencia->execute(['id' => $id]);
$producto = $sentencia->fetch();

if (!$producto) {
    mensaje('error', 'El producto no existe.');
    redirigir('/productos/index.php');
}

$errores = [];
$datos = [
    'nombre'      => $producto['nombre'],
    'descripcion' => $producto['descripcion'] ?? '',
    'precio'      => (string) $producto['precio'],
    'stock'       => (string) $producto['stock'],
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $datos['nombre']      = trim($_POST['nombre'] ?? '');
    $datos['descripcion'] = trim($_POST['descripcion'] ?? '');
    $datos['precio']      = trim($_POST['precio'] ?? '');
    $datos['stock']       = trim($_POST['stock'] ?? '');

    if ($datos['nombre'] === '') {
        $errores[] = 'El nombre del producto es obligatorio.';
    }

    if (!is_numeric($datos['precio']) || (float) $datos['precio'] < 0) {
        $errores[] = 'El precio debe ser un número mayor o igual a cero.';
    }

    if (filter_var($datos['stock'], FILTER_VALIDATE_INT) === false || (int) $datos['stock'] < 0) {
        $errores[] = 'El stock debe ser un número entero mayor o igual a cero.';
    }

    if (empty($errores)) {
        $sentencia = conexion()->prepare(
            'UPDATE productos
                SET nombre = :nombre,
                    descripcion = :descripcion,
                    precio = :precio,
                    stock = :stock
              WHERE producto_id = :id'
        );

        $sentencia->execute([
            'nombre'      => $datos['nombre'],
            'descripcion' => $datos['descripcion'] !== '' ? $datos['descripcion'] : null,
            'precio'      => (float) $datos['precio'],
            'stock'       => (int) $datos['stock'],
            'id'          => $id,
        ]);

        mensaje('exito', 'Producto actualizado correctamente.');
        redirigir('/productos/index.php');
    }
}

$titulo  = 'Editar producto';
$seccion = 'productos';
require __DIR__ . '/../includes/cabecera.php';
?>

<h1>Editar producto</h1>
<p class="subtitulo">Modifica los datos del producto #<?= (int) $id ?>.</p>

<?php foreach ($errores as $error): ?>
    <div class="aviso aviso-error"><?= e($error) ?></div>
<?php endforeach; ?>

<form method="post" action="/productos/editar.php" class="formulario">
    <input type="hidden" name="producto_id" value="<?= (int) $id ?>">

    <div class="campo">
        <label for="nombre">Nombre</label>
        <input type="text" id="nombre" name="nombre" maxlength="100" required
               value="<?= e($datos['nombre']) ?>">
    </div>

    <div class="campo">
        <label for="descripcion">Descripción</label>
        <textarea id="descripcion" name="descripcion"><?= e($datos['descripcion']) ?></textarea>
        <span class="ayuda">Opcional.</span>
    </div>

    <div class="campo-fila">
        <div class="campo">
            <label for="precio">Precio</label>
            <input type="number" id="precio" name="precio" min="0" step="0.01" required
                   value="<?= e($datos['precio']) ?>">
        </div>

        <div class="campo">
            <label for="stock">Stock</label>
            <input type="number" id="stock" name="stock" min="0" step="1" required
                   value="<?= e($datos['stock']) ?>">
        </div>
    </div>

    <button type="submit" class="boton">Guardar cambios</button>
    <a class="boton boton-secundario" href="/productos/index.php">Cancelar</a>
</form>

<?php require __DIR__ . '/../includes/pie.php';
