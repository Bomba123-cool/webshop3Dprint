<?php
/**
 * Front controller: alle verzoeken komen hier binnen en worden naar de juiste pagina gestuurd.
 * Werkt met Laravel Herd (nginx) en met Apache (via .htaccess).
 */
require __DIR__ . '/../src/bootstrap.php';

$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$path = rawurldecode($path);
if (BASE_URL !== '' && str_starts_with($path, BASE_URL)) {
    $path = substr($path, strlen(BASE_URL));
}
$path = trim($path, '/');

// Oude adressen zoals /shop.php doorsturen naar /shop
if (str_ends_with($path, '.php')) {
    $clean = substr($path, 0, -4);
    header('Location: ' . url($clean === 'index' ? '' : $clean), true, 301);
    exit;
}

$routes = [
    ''         => 'home',
    'shop'     => 'shop',
    'over-ons' => 'over-ons',
    'contact'  => 'contact',
    'offerte'  => 'offerte',
];

if (isset($routes[$path])) {
    require __DIR__ . '/../src/pages/' . $routes[$path] . '.php';
} elseif (preg_match('#^product/([a-z0-9-]+)$#', $path, $m)) {
    $_GET['slug'] = $m[1];
    require __DIR__ . '/../src/pages/product.php';
} else {
    require __DIR__ . '/../src/pages/404.php';
}
