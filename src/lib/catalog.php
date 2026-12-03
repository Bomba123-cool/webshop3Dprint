<?php
/** Producten en categorieën uit de database. */

function categories(): array
{
    return [
        'decoratie'         => 'Decoratie',
        'praktisch'         => 'Praktisch',
        'reserveonderdelen' => 'Reserveonderdelen',
        'gepersonaliseerd'  => 'Gepersonaliseerd',
    ];
}

/** Alle actieve producten, gesorteerd op populariteit. */
function products(): array
{
    static $products = null;
    if ($products !== null) {
        return $products;
    }

    $colors = [];
    foreach (db()->query('SELECT product_id, name, hex FROM product_colors ORDER BY sort_order, id') as $row) {
        $colors[(int) $row['product_id']][$row['name']] = $row['hex'];
    }

    $products = [];
    foreach (db()->query('SELECT * FROM products WHERE active = 1 ORDER BY popular, id') as $row) {
        $id = (int) $row['id'];
        $products[] = [
            'id'          => $id,
            'slug'        => $row['slug'],
            'name'        => $row['name'],
            'category'    => $row['category'],
            'price'       => (float) $row['price'],
            'popular'     => (int) $row['popular'],
            'shape'       => $row['shape'],
            'short'       => $row['short_description'],
            'description' => $row['description'],
            'material'    => $row['material'],
            'dimensions'  => $row['dimensions'],
            'weight'      => $row['weight'],
            'stock'       => (int) $row['stock'],
            'colors'      => $colors[$id] ?? ['Standaard' => '#c9ccd4'],
        ];
    }
    return $products;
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

function find_product_by_id(int $id): ?array
{
    foreach (products() as $product) {
        if ($product['id'] === $id) {
            return $product;
        }
    }
    return null;
}

/** Korte tekst over de voorraad, voor product- en winkelwagenpagina. */
function stock_label(int $stock): array
{
    if ($stock <= 0) return ['out', 'Uitverkocht'];
    if ($stock <= 5) return ['low', "Nog maar $stock op voorraad"];
    return ['in', 'Op voorraad · binnen 2 werkdagen verzonden'];
}
