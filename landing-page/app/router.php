<?php
$routes = [
    'inicio' => 'home.php',
    'como-pagar' => 'como-pagar.php',
    'consejos-financieros' => 'consejos-financieros.php',
    'ingresar' => 'ingresar.php',
    'renovar' => 'renovar.php',
    'solicitud' => 'solicitud.php',
];

$page = $_GET['page'] ?? 'inicio';
$page = is_string($page) ? $page : 'inicio';

if (!array_key_exists($page, $routes)) {
    http_response_code(404);
    $page = 'inicio';
}

require __DIR__ . '/../pages/' . $routes[$page];
