<?php
/**
 * Edición de un cliente existente.
 */

require_once __DIR__ . '/../config/conexion.php';
require_once __DIR__ . '/../includes/funciones.php';

$id = filter_input(INPUT_POST, 'cliente_id', FILTER_VALIDATE_INT)
    ?: filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    mensaje('error', 'Cliente no válido.');
    redirigir('/clientes/index.php');
}

$sentencia = conexion()->prepare(
    'SELECT cliente_id, nombre, apellido, email, telefono FROM clientes WHERE cliente_id = :id'
);
$sentencia->execute(['id' => $id]);
$cliente = $sentencia->fetch();

if (!$cliente) {
    mensaje('error', 'El cliente no existe.');
    redirigir('/clientes/index.php');
}

$errores = [];
$datos = [
    'nombre'   => $cliente['nombre'],
    'apellido' => $cliente['apellido'],
    'email'    => $cliente['email'],
    'telefono' => $cliente['telefono'] ?? '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $datos['nombre']   = trim($_POST['nombre'] ?? '');
    $datos['apellido'] = trim($_POST['apellido'] ?? '');
    $datos['email']    = trim($_POST['email'] ?? '');
    $datos['telefono'] = trim($_POST['telefono'] ?? '');

    if ($datos['nombre'] === '') {
        $errores[] = 'El nombre del cliente es obligatorio.';
    }

    if ($datos['apellido'] === '') {
        $errores[] = 'El apellido del cliente es obligatorio.';
    }

    if (!filter_var($datos['email'], FILTER_VALIDATE_EMAIL)) {
        $errores[] = 'El email no es válido.';
    } else {
        $sentencia = conexion()->prepare(
            'SELECT COUNT(*) FROM clientes WHERE email = :email AND cliente_id <> :id'
        );
        $sentencia->execute(['email' => $datos['email'], 'id' => $id]);

        if ((int) $sentencia->fetchColumn() > 0) {
            $errores[] = 'Ya existe otro cliente registrado con ese email.';
        }
    }

    if (empty($errores)) {
        $sentencia = conexion()->prepare(
            'UPDATE clientes
                SET nombre = :nombre,
                    apellido = :apellido,
                    email = :email,
                    telefono = :telefono
              WHERE cliente_id = :id'
        );

        $sentencia->execute([
            'nombre'   => $datos['nombre'],
            'apellido' => $datos['apellido'],
            'email'    => $datos['email'],
            'telefono' => $datos['telefono'] !== '' ? $datos['telefono'] : null,
            'id'       => $id,
        ]);

        mensaje('exito', 'Cliente actualizado correctamente.');
        redirigir('/clientes/index.php');
    }
}

$titulo  = 'Editar cliente';
$seccion = 'clientes';
require __DIR__ . '/../includes/cabecera.php';
?>

<h1>Editar cliente</h1>
<p class="subtitulo">Modifica los datos del cliente #<?= (int) $id ?>.</p>

<?php foreach ($errores as $error): ?>
    <div class="aviso aviso-error"><?= e($error) ?></div>
<?php endforeach; ?>

<form method="post" action="/clientes/editar.php" class="formulario">
    <input type="hidden" name="cliente_id" value="<?= (int) $id ?>">

    <div class="campo-fila">
        <div class="campo">
            <label for="nombre">Nombre</label>
            <input type="text" id="nombre" name="nombre" maxlength="80" required
                   value="<?= e($datos['nombre']) ?>">
        </div>

        <div class="campo">
            <label for="apellido">Apellido</label>
            <input type="text" id="apellido" name="apellido" maxlength="80" required
                   value="<?= e($datos['apellido']) ?>">
        </div>
    </div>

    <div class="campo">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" maxlength="120" required
               value="<?= e($datos['email']) ?>">
    </div>

    <div class="campo">
        <label for="telefono">Teléfono</label>
        <input type="text" id="telefono" name="telefono" maxlength="20"
               value="<?= e($datos['telefono']) ?>">
        <span class="ayuda">Opcional.</span>
    </div>

    <button type="submit" class="boton">Guardar cambios</button>
    <a class="boton boton-secundario" href="/clientes/index.php">Cancelar</a>
</form>

<?php require __DIR__ . '/../includes/pie.php';
