<?php
/**
 * Winkelwagen, opgeslagen in de sessie.
 * Prijzen en voorraad komen altijd uit de database, nooit uit de browser.
 *
 * $_SESSION['cart'] = ['12|Wit' => ['product_id' => 12, 'color' => 'Wit', 'qty' => 2], ...]
 */

const FREE_SHIPPING_FROM = 50.00;
const MAX_QTY_PER_LINE = 99;

function shipping_methods(): array
{
    return [
        'postnl'  => ['label' => 'Verzenden met PostNL', 'note' => '1–2 werkdagen', 'price' => 4.95],
        'afhalen' => ['label' => 'Afhalen in Eindhoven', 'note' => 'Strijp-S, na bericht dat je bestelling klaar is', 'price' => 0.00],
    ];
}

function payment_methods(): array
{
    return [
        'ideal'   => ['label' => 'iDEAL', 'note' => 'Direct betalen via je eigen bank'],
        'factuur' => ['label' => 'Op factuur', 'note' => 'Betalen binnen 14 dagen na ontvangst'],
        'contant' => ['label' => 'Betalen bij afhalen', 'note' => 'Contant of pin, alleen bij afhalen'],
    ];
}

function &cart_items(): array
{
    if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
    return $_SESSION['cart'];
}

function cart_key(int $productId, string $color): string
{
    return $productId . '|' . $color;
}

/** Hoeveel stuks van dit product al in de wagen liggen (alle kleuren samen). */
function cart_qty_for_product(int $productId, ?string $exceptKey = null): int
{
    $total = 0;
    foreach (cart_items() as $key => $item) {
        if ($item['product_id'] === $productId && $key !== $exceptKey) {
            $total += $item['qty'];
        }
    }
    return $total;
}

/** @return array{0: bool, 1: string} [gelukt, melding] */
function cart_add(int $productId, string $color, int $qty): array
{
    $product = find_product_by_id($productId);
    if (!$product) {
        return [false, 'Dit product bestaat niet (meer).'];
    }
    if (!isset($product['colors'][$color])) {
        $color = array_key_first($product['colors']);
    }

    $qty = max(1, min(MAX_QTY_PER_LINE, $qty));
    $available = $product['stock'] - cart_qty_for_product($productId);
    if ($product['stock'] <= 0) {
        return [false, "{$product['name']} is helaas uitverkocht."];
    }
    if ($available <= 0) {
        return [false, "Je hebt al alle beschikbare exemplaren van {$product['name']} in je winkelwagen."];
    }

    $message = "{$product['name']} ($color) is toegevoegd aan je winkelwagen.";
    if ($qty > $available) {
        $qty = $available;
        $message = "Er zijn er nog maar $available beschikbaar. We hebben $available stuks toegevoegd.";
    }

    $items = &cart_items();
    $key = cart_key($productId, $color);
    if (isset($items[$key])) {
        $items[$key]['qty'] = min(MAX_QTY_PER_LINE, $items[$key]['qty'] + $qty);
    } else {
        $items[$key] = ['product_id' => $productId, 'color' => $color, 'qty' => $qty];
    }
    return [true, $message];
}

/** Aantal aanpassen. Geeft een melding terug als het aantal is beperkt. */
function cart_update(string $key, int $qty): ?string
{
    $items = &cart_items();
    if (!isset($items[$key])) {
        return null;
    }
    if ($qty <= 0) {
        unset($items[$key]);
        return null;
    }
    $product = find_product_by_id($items[$key]['product_id']);
    $max = $product ? min(MAX_QTY_PER_LINE, $product['stock'] - cart_qty_for_product($product['id'], $key)) : 0;
    if ($max <= 0) {
        unset($items[$key]);
        return 'Dit product is niet meer beschikbaar en is verwijderd.';
    }
    $items[$key]['qty'] = min($qty, $max);
    return $qty > $max ? "Er zijn er nog maar $max beschikbaar." : null;
}

function cart_remove(string $key): void
{
    $items = &cart_items();
    unset($items[$key]);
}

function cart_clear(): void
{
    $_SESSION['cart'] = [];
}

function cart_count(): int
{
    return array_sum(array_column(cart_items(), 'qty'));
}

/**
 * Regels met actuele productgegevens. Verwijdert producten die niet meer bestaan
 * en verlaagt aantallen die hoger zijn dan de voorraad.
 */
function cart_lines(): array
{
    $items = &cart_items();
    $lines = [];
    $usedStock = [];

    foreach ($items as $key => $item) {
        $product = find_product_by_id((int) $item['product_id']);
        if (!$product || $product['stock'] <= 0) {
            unset($items[$key]);
            continue;
        }
        $left = $product['stock'] - ($usedStock[$product['id']] ?? 0);
        if ($left <= 0) {
            unset($items[$key]);
            continue;
        }
        if ($item['qty'] > $left) {
            $items[$key]['qty'] = $item['qty'] = $left;
        }
        $usedStock[$product['id']] = ($usedStock[$product['id']] ?? 0) + $item['qty'];

        $color = isset($product['colors'][$item['color']]) ? $item['color'] : array_key_first($product['colors']);
        $lines[] = [
            'key'     => $key,
            'product' => $product,
            'color'   => $color,
            'hex'     => $product['colors'][$color],
            'qty'     => $item['qty'],
            'unit'    => $product['price'],
            'total'   => round($product['price'] * $item['qty'], 2),
        ];
    }

    // Maximaal aantal per regel = voorraad min wat er in andere kleuren al in de wagen ligt
    foreach ($lines as &$line) {
        $others = $usedStock[$line['product']['id']] - $line['qty'];
        $line['max'] = min(MAX_QTY_PER_LINE, $line['product']['stock'] - $others);
    }
    return $lines;
}

function shipping_cost(string $method, float $subtotal): float
{
    $methods = shipping_methods();
    $cost = $methods[$method]['price'] ?? $methods['postnl']['price'];
    return ($method === 'postnl' && $subtotal >= FREE_SHIPPING_FROM) ? 0.0 : $cost;
}

function cart_totals(array $lines, string $shippingMethod = 'postnl'): array
{
    $subtotal = round(array_sum(array_column($lines, 'total')), 2);
    $shipping = shipping_cost($shippingMethod, $subtotal);
    $total = round($subtotal + $shipping, 2);

    return [
        'subtotal'           => $subtotal,
        'shipping'           => $shipping,
        'total'              => $total,
        'vat'                => round($total - $total / 1.21, 2), // 21% btw, inbegrepen in de prijs
        'free_shipping_left' => max(0, round(FREE_SHIPPING_FROM - $subtotal, 2)),
        'count'              => array_sum(array_column($lines, 'qty')),
    ];
}
