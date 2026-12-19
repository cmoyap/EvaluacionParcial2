<?php
/**
 * Registro de un nuevo cliente.
 */

require_once __DIR__ . '/../config/conexion.php';
require_once __DIR__ . '/../includes/funciones.php';

$errores = [];
$datos = [
    'nombre'   => '',
    'apellido' => '',
    'email'    => '',
    'telefono' => '',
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
        $sentencia = conexion()->prepare('SELECT COUNT(*) FROM clientes WHERE email = :email');
        $sentencia->execute(['email' => $datos['email']]);

        if ((int) $sentencia->fetchColumn() > 0) {
            $errores[] = 'Ya existe un cliente registrado con ese email.';
        }
    }

    if (empty($errores)) {
        $sentencia = conexion()->prepare(
            'INSERT INTO clientes (nombre, apellido, email, telefono)
             VALUES (:nombre, :apellido, :email, :telefono)'
        );

        $sentencia->execute([
            'nombre'   => $datos['nombre'],
            'apellido' => $datos['apellido'],
            'email'    => $datos['email'],
            'telefono' => $datos['telefono'] !== '' ? $datos['telefono'] : null,
        ]);

        mensaje('exito', 'Cliente registrado correctamente.');
        redirigir('/clientes/index.php');
    }
}

$titulo  = 'Nuevo cliente';
$seccion = 'clientes';
require __DIR__ . '/../includes/cabecera.php';
?>

<h1>Nuevo cliente</h1>
<p class="subtitulo">Registra un cliente en el sistema.</p>

<?php foreach ($errores as $error): ?>
    <div class="aviso aviso-error"><?= e($error) ?></div>
<?php endforeach; ?>

<form method="post" action="/clientes/crear.php" class="formulario">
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

    <button type="submit" class="boton">Guardar cliente</button>
    <a class="boton boton-secundario" href="/clientes/index.php">Cancelar</a>
</form>

<?php require __DIR__ . '/../includes/pie.php';
