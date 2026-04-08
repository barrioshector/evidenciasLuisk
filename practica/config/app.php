<?php
// =============================================================
// PASO 1: Archivo de configuración central
// =============================================================
// Este archivo define las constantes globales del blog.
// No debe imprimir nada (ni HTML, ni echo).
// Se cargará con require_once desde index.php y receta.php.
// =============================================================

define('BLOG_TITULO', 'Recetas de Mamá');
define('BLOG_AUTOR', 'Hector Barrios');
define('BLOG_ANIO', (int) date('Y'));
define('RECETAS_POR_PAGINA', 5);
