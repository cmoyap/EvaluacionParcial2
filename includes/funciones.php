<?php
/**
 * Funciones auxiliares compartidas por todos los módulos.
 */

/**
 * Escapa texto para mostrarlo en HTML de forma segura.
 */
function e(?string $texto): string
{
    return htmlspecialchars((string) $texto, ENT_QUOTES, 'UTF-8');
}

/**
 * Formatea un valor numérico como precio.
 */
function formatear_precio(float|int|string $valor): string
{
    return '$ ' . number_format((float) $valor, 2);
}

/**
 * Redirige a una ruta y detiene la ejecución.
 */
function redirigir(string $ruta): never
{
    header('Location: ' . $ruta);
    exit;
}

/**
 * Devuelve la clase CSS del enlace activo del menú.
 */
function activo(string $seccion, string $actual): string
{
    return $seccion === $actual ? 'activo' : '';
}

/**
 * Guarda un mensaje flash para mostrarlo en la siguiente petición.
 * Tipos disponibles: exito, error, aviso.
 */
function mensaje(string $tipo, string $texto): void
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    $_SESSION['mensajes'][] = ['tipo' => $tipo, 'texto' => $texto];
}

/**
 * Devuelve los mensajes flash pendientes y los limpia.
 */
function mensajes(): array
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    $pendientes = $_SESSION['mensajes'] ?? [];
    unset($_SESSION['mensajes']);

    return $pendientes;
}
