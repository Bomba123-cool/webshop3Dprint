<?php /** @var array $order */
$statusLabels = order_statuses();
$isPickup = $order['shipping_method'] === 'afhalen';
?>
<div class="order-grid">
    <div class="glass order-card">
        <h2 class="h3">Producten</h2>
        <ul class="order-items">
            <?php foreach ($order['items'] as $item): $p = $item['product_id'] ? find_product_by_id((int) $item['product_id']) : null; ?>
                <li>
                    <span class="mini-lines__media">
                        <?= $p ? product_visual($p, $item['color']) : '' ?>
                        <span class="mini-lines__qty"><?= (int) $item['quantity'] ?></span>
                    </span>
                    <span class="mini-lines__name">
                        <?php if ($p): ?><a href="<?= e(url('product/' . $item['product_slug'])) ?>"><?= e($item['product_name']) ?></a><?php else: ?><?= e($item['product_name']) ?><?php endif; ?>
                        <small><?= e($item['color']) ?> · <?= (int) $item['quantity'] ?> × <?= price((float) $item['unit_price']) ?></small>
                    </span>
                    <span><?= price((float) $item['line_total']) ?></span>
                </li>
            <?php endforeach; ?>
        </ul>
        <dl class="summary__rows">
            <div><dt>Subtotaal</dt><dd><?= price((float) $order['subtotal']) ?></dd></div>
            <div><dt>Verzending</dt><dd><?= (float) $order['shipping_cost'] > 0 ? price((float) $order['shipping_cost']) : 'Gratis' ?></dd></div>
            <div class="summary__total"><dt>Totaal</dt><dd><?= price((float) $order['total']) ?></dd></div>
        </dl>
        <p class="summary__vat">Inclusief <?= price(round((float) $order['total'] - (float) $order['total'] / 1.21, 2)) ?> btw.</p>
    </div>

    <div class="order-side">
        <div class="glass order-card">
            <h2 class="h3">Gegevens</h2>
            <dl class="order-facts">
                <div><dt>Bestelnummer</dt><dd><?= e($order['order_number']) ?></dd></div>
                <div><dt>Datum</dt><dd><?= e(order_date($order['created_at'])) ?></dd></div>
                <div><dt>Status</dt><dd><span class="status status--<?= e($order['status']) ?>"><?= e($statusLabels[$order['status']] ?? $order['status']) ?></span></dd></div>
                <div><dt>Betaling</dt><dd><?= e(payment_methods()[$order['payment_method']]['label'] ?? $order['payment_method']) ?></dd></div>
                <div><dt>Verzending</dt><dd><?= e(shipping_methods()[$order['shipping_method']]['label'] ?? $order['shipping_method']) ?></dd></div>
            </dl>
        </div>
        <div class="glass order-card">
            <h2 class="h3"><?= $isPickup ? 'Afhaaladres' : 'Bezorgadres' ?></h2>
            <address class="order-address">
                <?php if ($isPickup): ?>
                    Vormlab<br>Strijp-S, Torenallee 20<br>5617 BC Eindhoven
                <?php else: ?>
                    <?= e($order['first_name'] . ' ' . $order['last_name']) ?><br>
                    <?= e($order['street'] . ' ' . $order['house_number']) ?><br>
                    <?= e($order['postcode'] . ' ' . $order['city']) ?>
                <?php endif; ?>
                <br><br><?= e($order['email']) ?><?= $order['phone'] ? '<br>' . e($order['phone']) : '' ?>
            </address>
            <?php if ($order['notes']): ?>
                <p class="muted" style="margin-top:1rem;font-size:.9rem">Opmerking: <?= e($order['notes']) ?></p>
            <?php endif; ?>
        </div>
    </div>
</div>
