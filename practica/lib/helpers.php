<?php
// =============================================================
// PASO 2: Librería de funciones reutilizables
// =============================================================
// Este archivo será cargado con require_once.
// No uses include aquí — si se carga dos veces sin _once
// PHP lanzaría "Fatal Error: Cannot redeclare ...".
// =============================================================

/**
 * esc() — Escapar texto para mostrar en HTML de forma segura.
 */
function esc(string $texto): string
{
    return htmlspecialchars($texto, ENT_QUOTES, 'UTF-8');
}

/**
 * formatearFecha() — Convertir fecha de YYYY-MM-DD a "D de MES de YYYY".
 */
function formatearFecha(string $fecha): string
{
    $meses = [
        'enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio',
        'julio', 'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre'
    ];

    $timestamp = strtotime($fecha);
    if ($timestamp === false) {
        return $fecha;
    }

    $dia = date('j', $timestamp);
    $mes = $meses[(int) date('n', $timestamp) - 1];
    $anio = date('Y', $timestamp);

    return $dia . ' de ' . $mes . ' de ' . $anio;
}

/**
 * extracto() — Recortar texto largo y agregar '...' al final.
 */
function extracto(string $texto, int $max = 100): string
{
    if (function_exists('mb_strlen') && function_exists('mb_substr')) {
        if (mb_strlen($texto, 'UTF-8') > $max) {
            return mb_substr($texto, 0, $max, 'UTF-8') . '...';
        }
        return $texto;
    }

    if (strlen($texto) > $max) {
        return substr($texto, 0, $max) . '...';
    }

    return $texto;
}
