<?php
/** Bestellingen plaatsen en opvragen. */

function order_statuses(): array
{
    return [
        'in_behandeling' => 'In behandeling',
        'betaald'        => 'Betaald',
        'verzonden'      => 'Verzonden',
        'afgerond'       => 'Afgerond',
        'geannuleerd'    => 'Geannuleerd',
    ];
}

/**
 * Slaat de bestelling op en verlaagt de voorraad, alles in één transactie.
 * Gooit een RuntimeException als er intussen te weinig voorraad is.
 */
function place_order(array $data, array $lines, ?int $userId): array
{
    $pdo = db();
    $pdo->beginTransaction();
    try {
        // Benodigde aantallen per product
        $needed = [];
        foreach ($lines as $line) {
            $needed[$line['product']['id']] = ($needed[$line['product']['id']] ?? 0) + $line['qty'];
        }

        // Producten vergrendelen tot de transactie klaar is, zodat twee klanten niet hetzelfde laatste stuk kopen
        $placeholders = implode(',', array_fill(0, count($needed), '?'));
        $stmt = $pdo->prepare("SELECT id, name, price, stock FROM products WHERE active = 1 AND id IN ($placeholders) FOR UPDATE");
        $stmt->execute(array_keys($needed));
        $current = [];
        foreach ($stmt as $row) {
            $current[(int) $row['id']] = $row;
        }

        foreach ($needed as $id => $qty) {
            if (!isset($current[$id])) {
                throw new RuntimeException('Een product in je winkelwagen is niet meer beschikbaar.');
            }
            if ((int) $current[$id]['stock'] < $qty) {
                throw new RuntimeException("Van {$current[$id]['name']} zijn er nog maar {$current[$id]['stock']} op voorraad. Pas je winkelwagen aan.");
            }
        }

        // Bedragen opnieuw berekenen met de prijzen uit de database
        $subtotal = 0.0;
        foreach ($lines as &$line) {
            $line['unit'] = (float) $current[$line['product']['id']]['price'];
            $line['total'] = round($line['unit'] * $line['qty'], 2);
            $subtotal += $line['total'];
        }
        unset($line);
        $subtotal = round($subtotal, 2);
        $shipping = shipping_cost($data['shipping'], $subtotal);
        $total = round($subtotal + $shipping, 2);

        $isPickup = $data['shipping'] === 'afhalen';
        $pdo->prepare(
            'INSERT INTO orders (user_id, status, email, first_name, last_name, phone, street, house_number, postcode, city,
                                 shipping_method, payment_method, notes, subtotal, shipping_cost, total)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
        )->execute([
            $userId,
            $data['payment'] === 'ideal' ? 'betaald' : 'in_behandeling', // iDEAL is een demo: direct "betaald"
            mb_strtolower($data['email']), $data['first_name'], $data['last_name'], $data['phone'] ?: null,
            $isPickup ? null : $data['street'], $isPickup ? null : $data['house_number'],
            $isPickup ? null : normalize_postcode($data['postcode']), $isPickup ? null : $data['city'],
            $data['shipping'], $data['payment'], $data['notes'] ?: null,
            $subtotal, $shipping, $total,
        ]);
        $orderId = (int) $pdo->lastInsertId();
        $number = sprintf('VL%s-%05d', date('y'), $orderId);
        $pdo->prepare('UPDATE orders SET order_number = ? WHERE id = ?')->execute([$number, $orderId]);

        $insertItem = $pdo->prepare(
            'INSERT INTO order_items (order_id, product_id, product_name, product_slug, color, unit_price, quantity, line_total)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
        );
        foreach ($lines as $line) {
            $insertItem->execute([
                $orderId, $line['product']['id'], $line['product']['name'], $line['product']['slug'],
                $line['color'], $line['unit'], $line['qty'], $line['total'],
            ]);
        }

        $updateStock = $pdo->prepare('UPDATE products SET stock = stock - ? WHERE id = ?');
        foreach ($needed as $id => $qty) {
            $updateStock->execute([$qty, $id]);
        }

        $pdo->commit();
    } catch (Throwable $e) {
        $pdo->rollBack();
        throw $e;
    }

    return find_order($number);
}

function find_order(string $number): ?array
{
    $stmt = db()->prepare('SELECT * FROM orders WHERE order_number = ?');
    $stmt->execute([$number]);
    $order = $stmt->fetch();
    if (!$order) {
        return null;
    }
    $items = db()->prepare('SELECT * FROM order_items WHERE order_id = ? ORDER BY id');
    $items->execute([$order['id']]);
    $order['items'] = $items->fetchAll();
    return $order;
}

function user_orders(int $userId): array
{
    $stmt = db()->prepare(
        'SELECT o.*, (SELECT SUM(quantity) FROM order_items WHERE order_id = o.id) AS item_count
         FROM orders o WHERE user_id = ? ORDER BY created_at DESC, id DESC'
    );
    $stmt->execute([$userId]);
    return $stmt->fetchAll();
}

/** Een bestelling mag alleen bekeken worden door de eigenaar of in de sessie waarin hij is geplaatst. */
function can_view_order(array $order): bool
{
    $user = current_user();
    if ($user && (int) $order['user_id'] === (int) $user['id']) {
        return true;
    }
    return in_array($order['order_number'], $_SESSION['my_orders'] ?? [], true);
}

function order_date(string $timestamp): string
{
    $months = ['januari', 'februari', 'maart', 'april', 'mei', 'juni', 'juli', 'augustus', 'september', 'oktober', 'november', 'december'];
    $t = strtotime($timestamp);
    return date('j', $t) . ' ' . $months[(int) date('n', $t) - 1] . ' ' . date('Y', $t);
}
