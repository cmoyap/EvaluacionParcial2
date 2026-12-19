<?php
/**
 * Listado de clientes.
 */

require_once __DIR__ . '/../config/conexion.php';
require_once __DIR__ . '/../includes/funciones.php';

$clientes = conexion()
    ->query('SELECT cliente_id, nombre, apellido, email, telefono FROM clientes ORDER BY cliente_id')
    ->fetchAll();

$titulo  = 'Clientes';
$seccion = 'clientes';
require __DIR__ . '/../includes/cabecera.php';
?>

<div class="acciones">
    <div>
        <h1>Clientes</h1>
        <p class="subtitulo">Datos de contacto de los clientes del negocio.</p>
    </div>
    <a class="boton" href="/clientes/crear.php">Nuevo cliente</a>
</div>

<?php if (empty($clientes)): ?>
    <div class="vacio">
        <p>No hay clientes registrados.</p>
        <a class="boton" href="/clientes/crear.php">Registrar el primero</a>
    </div>
<?php else: ?>
    <div class="tabla-contenedor">
        <table class="tabla">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Email</th>
                    <th>Teléfono</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($clientes as $cliente): ?>
                    <tr>
                        <td><?= (int) $cliente['cliente_id'] ?></td>
                        <td><?= e($cliente['nombre'] . ' ' . $cliente['apellido']) ?></td>
                        <td><?= e($cliente['email']) ?></td>
                        <td><?= e($cliente['telefono']) ?: '—' ?></td>
                        <td>
                            <div class="tabla-acciones">
                                <a class="boton boton-secundario boton-pequeno"
                                   href="/clientes/editar.php?id=<?= (int) $cliente['cliente_id'] ?>">Editar</a>
                                <form method="post" action="/clientes/eliminar.php"
                                      onsubmit="return confirm('¿Eliminar este cliente?');">
                                    <input type="hidden" name="cliente_id" value="<?= (int) $cliente['cliente_id'] ?>">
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
