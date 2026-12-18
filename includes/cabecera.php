<?php
/**
 * Cabecera común: estructura inicial del HTML, menú y mensajes flash.
 *
 * Variables opcionales antes de incluir este archivo:
 *   $titulo  Título de la pestaña del navegador.
 *   $seccion Sección activa del menú (inicio, productos, clientes, ventas).
 */

require_once __DIR__ . '/funciones.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$titulo  = $titulo ?? 'Sistema de Gestión de Ventas';
$seccion = $seccion ?? '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($titulo) ?> · Gestión de Ventas</title>
    <link rel="stylesheet" href="/assets/css/estilos.css">
</head>
<body>
    <header class="barra">
        <a class="marca" href="/index.php">Gestión de Ventas</a>
        <nav class="menu">
            <a class="<?= activo($seccion, 'inicio') ?>" href="/index.php">Inicio</a>
            <a class="<?= activo($seccion, 'productos') ?>" href="/productos/index.php">Productos</a>
            <a class="<?= activo($seccion, 'clientes') ?>" href="/clientes/index.php">Clientes</a>
            <a class="<?= activo($seccion, 'ventas') ?>" href="/ventas/index.php">Ventas</a>
        </nav>
    </header>

    <main class="contenido">
        <?php foreach (mensajes() as $aviso): ?>
            <div class="aviso aviso-<?= e($aviso['tipo']) ?>"><?= e($aviso['texto']) ?></div>
        <?php endforeach; ?>
