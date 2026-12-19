<?php
/**
 * Eliminación de un producto (solo por POST).
 */

require_once __DIR__ . '/../config/conexion.php';
require_once __DIR__ . '/../includes/funciones.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirigir('/productos/index.php');
}

$id = filter_input(INPUT_POST, 'producto_id', FILTER_VALIDATE_INT);

if (!$id) {
    mensaje('error', 'Producto no válido.');
    redirigir('/productos/index.php');
}

try {
    $sentencia = conexion()->prepare('DELETE FROM productos WHERE producto_id = :id');
    $sentencia->execute(['id' => $id]);

    if ($sentencia->rowCount() > 0) {
        mensaje('exito', 'Producto eliminado correctamente.');
    } else {
        mensaje('aviso', 'El producto no existe.');
    }
} catch (PDOException $e) {
    // Violación de llave foránea: el producto tiene ventas asociadas
    if ($e->getCode() === '23503') {
        mensaje('error', 'No se puede eliminar el producto porque tiene ventas asociadas.');
    } else {
        mensaje('error', 'Ocurrió un error al eliminar el producto.');
    }
}

redirigir('/productos/index.php');
