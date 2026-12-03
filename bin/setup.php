<?php
/**
 * Installeert de database: maakt de tabellen aan en vult de producten.
 *
 *   php bin/setup.php          tabellen aanmaken (indien nodig) en producten toevoegen als de tabel leeg is
 *   php bin/setup.php --fresh  ALLES verwijderen (ook gebruikers en bestellingen) en opnieuw beginnen
 */
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    exit('Alleen via de terminal te gebruiken.');
}

$config = require __DIR__ . '/../config/config.php';
$c = $config['db'];
$fresh = in_array('--fresh', $argv, true);

$pdo = new PDO("mysql:host={$c['host']};charset={$c['charset']}", $c['user'], $c['pass'], [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);
$pdo->exec("CREATE DATABASE IF NOT EXISTS `{$c['name']}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
$pdo->exec("USE `{$c['name']}`");

// Oude producttabel uit de eerste versie (zonder slug) of --fresh: opnieuw beginnen
$hasOldProducts = (bool) $pdo->query("SHOW TABLES LIKE 'products'")->fetch()
    && !$pdo->query("SHOW COLUMNS FROM products LIKE 'slug'")->fetch();

if ($fresh || $hasOldProducts) {
    $pdo->exec('SET FOREIGN_KEY_CHECKS = 0');
    $tables = $fresh ? ['order_items', 'orders', 'users', 'product_colors', 'products'] : ['product_colors', 'products'];
    foreach ($tables as $table) {
        $pdo->exec("DROP TABLE IF EXISTS `$table`");
    }
    $pdo->exec('SET FOREIGN_KEY_CHECKS = 1');
    echo $fresh ? "Alle tabellen verwijderd.\n" : "Oude producttabel vervangen.\n";
}

// Schema uitvoeren (CREATE DATABASE en USE overslaan, die zijn hierboven al gedaan)
$sql = file_get_contents(__DIR__ . '/../sql/schema.sql');
$sql = preg_replace('/^\s*--.*$/m', '', $sql);
foreach (array_filter(array_map('trim', explode(';', $sql))) as $statement) {
    if (preg_match('/^(CREATE DATABASE|USE)\b/i', $statement)) {
        continue;
    }
    $pdo->exec($statement);
}
echo "Tabellen klaar.\n";

if ((int) $pdo->query('SELECT COUNT(*) FROM products')->fetchColumn() > 0) {
    echo "Producten staan er al in, niets toegevoegd.\n";
    exit(0);
}

$products = require __DIR__ . '/../src/data/products.php';
$insertProduct = $pdo->prepare(
    'INSERT INTO products (slug, name, category, price, short_description, description, material, dimensions, weight, shape, popular, stock)
     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
);
$insertColor = $pdo->prepare('INSERT INTO product_colors (product_id, name, hex, sort_order) VALUES (?, ?, ?, ?)');

$pdo->beginTransaction();
foreach ($products as $p) {
    $insertProduct->execute([
        $p['slug'], $p['name'], $p['category'], $p['price'], $p['short'], $p['description'],
        $p['material'], $p['dimensions'], $p['weight'], $p['shape'], $p['popular'], $p['stock'] ?? 25,
    ]);
    $id = (int) $pdo->lastInsertId();
    $i = 0;
    foreach ($p['colors'] as $name => $hex) {
        $insertColor->execute([$id, $name, $hex, $i++]);
    }
}
$pdo->commit();
echo count($products) . " producten toegevoegd.\n";
