<?php
/**
 * Eliminación de un cliente (solo por POST).
 */

require_once __DIR__ . '/../config/conexion.php';
require_once __DIR__ . '/../includes/funciones.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirigir('/clientes/index.php');
}

$id = filter_input(INPUT_POST, 'cliente_id', FILTER_VALIDATE_INT);

if (!$id) {
    mensaje('error', 'Cliente no válido.');
    redirigir('/clientes/index.php');
}

try {
    $sentencia = conexion()->prepare('DELETE FROM clientes WHERE cliente_id = :id');
    $sentencia->execute(['id' => $id]);

    if ($sentencia->rowCount() > 0) {
        mensaje('exito', 'Cliente eliminado correctamente.');
    } else {
        mensaje('aviso', 'El cliente no existe.');
    }
} catch (PDOException $e) {
    // Violación de llave foránea: el cliente tiene ventas asociadas
    if ($e->getCode() === '23503') {
        mensaje('error', 'No se puede eliminar el cliente porque tiene ventas asociadas.');
    } else {
        mensaje('error', 'Ocurrió un error al eliminar el cliente.');
    }
}

redirigir('/clientes/index.php');
