<?php
require_once __DIR__ . '/../bootstrap.php';

// ---------- Acties: toevoegen, aantal wijzigen, verwijderen, legen ----------
if (is_post()) {
    $action = input('action', 20);
    $key = input('key', 80);

    switch ($action) {
        case 'add':
            [$ok, $message] = cart_add((int) ($_POST['product_id'] ?? 0), input('kleur', 40), (int) ($_POST['aantal'] ?? 1));
            if (wants_json()) {
                json_response(['ok' => $ok, 'message' => $message, 'count' => cart_count()], $ok ? 200 : 422);
            }
            flash($ok ? 'success' : 'error', $message);
            redirect($ok ? 'winkelwagen' : safe_path(input('terug', 120), 'winkelwagen'));

        case 'update':
            if ($message = cart_update($key, (int) ($_POST['aantal'] ?? 0))) {
                flash('info', $message);
            }
            break;

        case 'remove':
            cart_remove($key);
            flash('success', 'Het product is uit je winkelwagen verwijderd.');
            break;

        case 'clear':
            cart_clear();
            flash('success', 'Je winkelwagen is leeggemaakt.');
            break;
    }
    redirect('winkelwagen');
}

$lines = cart_lines();
$totals = cart_totals($lines);

$page = [
    'title'       => 'Winkelwagen',
    'description' => 'Bekijk de producten in je winkelwagen bij Vormlab, pas aantallen aan en ga verder naar afrekenen.',
    'nav'         => 'cart',
    'path'        => 'winkelwagen',
    'noindex'     => true,
];
require __DIR__ . '/../includes/header.php';
?>

<section class="page-head">
    <div class="container">
        <div class="giant giant--sm" aria-hidden="true"><span class="giant__word">Winkelwagen</span></div>
        <div class="page-head__title">
            <ol class="breadcrumbs" aria-label="Kruimelpad">
                <li><a href="<?= e(url()) ?>">Home</a></li>
                <li aria-current="page">Winkelwagen</li>
            </ol>
            <h1 class="h2">Je winkelwagen</h1>
            <?php if ($lines): ?>
                <p class="lead"><?= $totals['count'] ?> <?= $totals['count'] === 1 ? 'product' : 'producten' ?> in je winkelwagen.</p>
            <?php endif; ?>
        </div>
    </div>
</section>

<section class="section--tight">
    <div class="container">
        <?php if (!$lines): ?>
            <div class="empty glass">
                <svg class="empty__icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 7h14l-1.2 11.2a2 2 0 0 1-2 1.8H8.2a2 2 0 0 1-2-1.8L5 7Z"/><path d="M9 10V6a3 3 0 0 1 6 0v4"/></svg>
                <h2 class="h3">Je winkelwagen is leeg</h2>
                <p>Ontdek onze 3D-geprinte producten of vraag een offerte aan voor een print op maat.</p>
                <div class="cta__actions">
                    <a href="<?= e(url('shop')) ?>" class="btn btn--light">Naar de webshop</a>
                    <a href="<?= e(url('offerte')) ?>" class="btn btn--ghost">Offerte aanvragen</a>
                </div>
            </div>
        <?php else: ?>
            <div class="cart">
                <div class="cart__lines">
                    <?php foreach ($lines as $line): $p = $line['product']; ?>
                        <article class="cart-line glass">
                            <a href="<?= e(url('product/' . $p['slug'])) ?>" class="cart-line__media" tabindex="-1" aria-hidden="true">
                                <?= product_visual($p, $line['color']) ?>
                            </a>
                            <div class="cart-line__info">
                                <h2 class="cart-line__title"><a href="<?= e(url('product/' . $p['slug'])) ?>"><?= e($p['name']) ?></a></h2>
                                <p class="cart-line__meta">
                                    <span class="color-dot" style="--swatch: <?= e($line['hex']) ?>"></span><?= e($line['color']) ?>
                                    · <?= e($p['material']) ?> · <?= price($line['unit']) ?> per stuk
                                </p>
                                <?php if ($line['max'] <= 5): ?>
                                    <p class="cart-line__stock">Nog maar <?= $p['stock'] ?> op voorraad</p>
                                <?php endif; ?>
                            </div>

                            <form method="post" class="cart-line__qty" data-autosubmit>
                                <?= csrf_field() ?>
                                <input type="hidden" name="action" value="update">
                                <input type="hidden" name="key" value="<?= e($line['key']) ?>">
                                <label class="visually-hidden" for="qty-<?= e(md5($line['key'])) ?>">Aantal <?= e($p['name']) ?></label>
                                <div class="stepper stepper--sm" data-stepper>
                                    <button type="button" class="stepper__btn" data-step="-1" aria-label="Eén minder">−</button>
                                    <input class="stepper__input" type="number" id="qty-<?= e(md5($line['key'])) ?>" name="aantal"
                                           value="<?= $line['qty'] ?>" min="0" max="<?= $line['max'] ?>" inputmode="numeric">
                                    <button type="button" class="stepper__btn" data-step="1" aria-label="Eén meer">+</button>
                                </div>
                                <noscript><button type="submit" class="btn btn--ghost btn--sm">Bijwerken</button></noscript>
                            </form>

                            <p class="cart-line__total"><?= price($line['total']) ?></p>

                            <form method="post" class="cart-line__remove">
                                <?= csrf_field() ?>
                                <input type="hidden" name="action" value="remove">
                                <input type="hidden" name="key" value="<?= e($line['key']) ?>">
                                <button type="submit" class="icon-btn" aria-label="<?= e($p['name']) ?> verwijderen" title="Verwijderen">
                                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h16M10 11v6M14 11v6M6 7l1 12a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2l1-12M9 7V4h6v3"/></svg>
                                </button>
                            </form>
                        </article>
                    <?php endforeach; ?>

                    <div class="cart__below">
                        <a href="<?= e(url('shop')) ?>" class="btn btn--ghost btn--sm">← Verder winkelen</a>
                        <form method="post">
                            <?= csrf_field() ?>
                            <input type="hidden" name="action" value="clear">
                            <button type="submit" class="link-btn" data-confirm="Weet je zeker dat je je winkelwagen wilt leegmaken?">Winkelwagen leegmaken</button>
                        </form>
                    </div>
                </div>

                <aside class="summary glass glass--glow" aria-labelledby="summary-title">
                    <h2 class="h3" id="summary-title">Overzicht</h2>
                    <dl class="summary__rows">
                        <div><dt>Subtotaal</dt><dd><?= price($totals['subtotal']) ?></dd></div>
                        <div><dt>Verzending (PostNL)</dt><dd><?= $totals['shipping'] > 0 ? price($totals['shipping']) : 'Gratis' ?></dd></div>
                        <div class="summary__total"><dt>Totaal</dt><dd><?= price($totals['total']) ?></dd></div>
                    </dl>
                    <p class="summary__vat">Inclusief <?= price($totals['vat']) ?> btw. Afhalen in Eindhoven is altijd gratis.</p>

                    <?php if ($totals['free_shipping_left'] > 0): ?>
                        <div class="progress" role="img" aria-label="Nog <?= price($totals['free_shipping_left']) ?> tot gratis verzending">
                            <p>Nog <strong><?= price($totals['free_shipping_left']) ?></strong> tot gratis verzending</p>
                            <div class="progress__bar"><span style="width: <?= min(100, round($totals['subtotal'] / FREE_SHIPPING_FROM * 100)) ?>%"></span></div>
                        </div>
                    <?php else: ?>
                        <p class="summary__free">✓ Je bestelling wordt gratis verzonden</p>
                    <?php endif; ?>

                    <a href="<?= e(url('afrekenen')) ?>" class="btn btn--light btn--lg btn--block">Verder naar afrekenen</a>
                    <ul class="checklist summary__trust">
                        <li>Veilig betalen met iDEAL of op factuur</li>
                        <li>30 dagen bedenktijd</li>
                        <li>Geprint en verzonden vanuit Eindhoven</li>
                    </ul>
                </aside>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require __DIR__ . '/../includes/footer.php'; ?>
