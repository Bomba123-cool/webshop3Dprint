<?php
declare(strict_types=1);

$config = require __DIR__ . '/../config/config.php';

// Basispad van de site, bijv. /web/webshop3Dprint/public
define('BASE_URL', rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/'));

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function url(string $path = ''): string
{
    return BASE_URL . '/' . ltrim($path, '/');
}

function absolute_url(string $path = ''): string
{
    $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    return $scheme . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost') . url($path);
}

function price(float $amount): string
{
    return '€' . number_format($amount, 2, ',', '.');
}

function products(): array
{
    static $products = null;
    return $products ??= require __DIR__ . '/data/products.php';
}

function categories(): array
{
    return [
        'decoratie'         => 'Decoratie',
        'praktisch'         => 'Praktisch',
        'reserveonderdelen' => 'Reserveonderdelen',
        'gepersonaliseerd'  => 'Gepersonaliseerd',
    ];
}

function find_product(string $slug): ?array
{
    foreach (products() as $product) {
        if ($product['slug'] === $slug) {
            return $product;
        }
    }
    return null;
}

/** Kleur lichter (positief) of donkerder (negatief) maken, $amount tussen -1 en 1. */
function shade(string $hex, float $amount): string
{
    $hex = ltrim($hex, '#');
    $rgb = array_map('hexdec', str_split($hex, 2));
    foreach ($rgb as &$c) {
        $c = $amount >= 0 ? $c + (255 - $c) * $amount : $c * (1 + $amount);
        $c = max(0, min(255, (int) round($c)));
    }
    return sprintf('#%02x%02x%02x', ...$rgb);
}

require __DIR__ . '/includes/product-visual.php';
