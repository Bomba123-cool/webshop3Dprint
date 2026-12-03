<?php
require_once __DIR__ . '/../bootstrap.php';

$product = find_product((string) ($_GET['slug'] ?? ''));
if ($product === null) {
    http_response_code(404);
    require __DIR__ . '/404.php';
    exit;
}

$catName = categories()[$product['category']];
$page = [
    'title'       => $product['name'] . ' – ' . $product['material'] . ' 3D-print',
    'description' => $product['short'] . ' Materiaal: ' . $product['material'] . ', afmetingen ' . $product['dimensions'] . '. Nu voor ' . price($product['price']) . ' bij Vormlab.',
    'nav'         => 'shop',
    'path'        => 'product/' . $product['slug'],
    'og_type'     => 'product',
];

$related = array_values(array_filter(products(), fn($p) => $p['category'] === $product['category'] && $p['slug'] !== $product['slug']));
if (count($related) < 4) {
    foreach (products() as $p) {
        if ($p['slug'] !== $product['slug'] && !in_array($p, $related, true)) {
            $related[] = $p;
        }
    }
}
$related = array_slice($related, 0, 4);
$firstColor = array_key_first($product['colors']);

require __DIR__ . '/../includes/header.php';
?>

<section class="page-head" style="padding-bottom:0">
    <div class="container">
        <ol class="breadcrumbs" aria-label="Kruimelpad">
            <li><a href="<?= e(url()) ?>">Home</a></li>
            <li><a href="<?= e(url('shop')) ?>">Webshop</a></li>
            <li><a href="<?= e(url('shop?categorie=' . $product['category'])) ?>"><?= e($catName) ?></a></li>
            <li aria-current="page"><?= e($product['name']) ?></li>
        </ol>
    </div>
</section>

<section class="section--tight">
    <div class="container">
        <div class="product" data-product>
            <div class="gallery">
                <div class="gallery__thumbs" aria-label="Kleuren bekijken">
                    <?php foreach ($product['colors'] as $name => $hex): ?>
                        <button type="button" class="gallery__thumb<?= $name === $firstColor ? ' is-active' : '' ?>" data-color="<?= e($name) ?>" aria-label="Toon <?= e($name) ?>">
                            <?= product_visual($product, $name) ?>
                        </button>
                    <?php endforeach; ?>
                </div>
                <div class="gallery__main glass">
                    <?php foreach ($product['colors'] as $name => $hex): ?>
                        <?= str_replace('<svg ', '<svg data-variant="' . e($name) . '"' . ($name === $firstColor ? '' : ' hidden') . ' ', product_visual($product, $name)) ?>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="product__info">
                <?php [$stockState, $stockText] = stock_label($product['stock']); ?>
                <span class="pill pill--<?= e($stockState) ?>"><span class="pill__dot"></span> <?= e($stockText) ?></span>
                <h1 class="h1"><?= e($product['name']) ?></h1>
                <p class="lead"><?= e($product['short']) ?></p>

                <form class="buybox glass" method="post" action="<?= e(url('winkelwagen')) ?>" data-cart-form>
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="add">
                    <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                    <input type="hidden" name="terug" value="product/<?= e($product['slug']) ?>">

                    <p class="product__price"><?= price($product['price']) ?><small>incl. btw</small></p>

                    <fieldset class="buybox__row">
                        <legend class="buybox__label">Kleur: <strong data-color-name><?= e($firstColor) ?></strong></legend>
                        <div class="swatches">
                            <?php foreach ($product['colors'] as $name => $hex): ?>
                                <label class="swatch" style="--swatch: <?= e($hex) ?>" title="<?= e($name) ?>">
                                    <input type="radio" name="kleur" value="<?= e($name) ?>"<?= $name === $firstColor ? ' checked' : '' ?>>
                                    <span class="visually-hidden"><?= e($name) ?></span>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    </fieldset>

                    <?php if ($product['stock'] > 0): ?>
                        <div class="buybox__row">
                            <label class="buybox__label" for="qty">Aantal</label>
                            <div class="stepper" data-stepper>
                                <button type="button" class="stepper__btn" data-step="-1" aria-label="Eén minder">−</button>
                                <input class="stepper__input" type="number" id="qty" name="aantal" value="1" min="1" max="<?= min(MAX_QTY_PER_LINE, $product['stock']) ?>" inputmode="numeric">
                                <button type="button" class="stepper__btn" data-step="1" aria-label="Eén meer">+</button>
                            </div>
                        </div>
                    <?php endif; ?>

                    <div class="buybox__actions">
                        <?php if ($product['stock'] > 0): ?>
                            <button type="submit" class="btn btn--light btn--lg">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 7h14l-1.2 11.2a2 2 0 0 1-2 1.8H8.2a2 2 0 0 1-2-1.8L5 7Z"/><path d="M9 10V6a3 3 0 0 1 6 0v4"/></svg>
                                In winkelwagen
                            </button>
                        <?php else: ?>
                            <button type="button" class="btn btn--light btn--lg" disabled>Uitverkocht</button>
                        <?php endif; ?>
                        <a href="<?= e(url('contact?onderwerp=' . rawurlencode('Vraag over: ' . $product['name']))) ?>" class="btn btn--ghost btn--lg">Vraag over dit product</a>
                    </div>
                    <p class="buybox__note">Gratis verzending vanaf €50 · 30 dagen bedenktijd · Andere maat of kleur? <a href="<?= e(url('contact?onderwerp=' . rawurlencode('Vraag over: ' . $product['name']))) ?>">Neem contact op</a>.</p>
                </form>

                <dl class="specs">
                    <div class="spec"><dt>Materiaal</dt><dd><?= e($product['material']) ?></dd></div>
                    <div class="spec"><dt>Afmetingen</dt><dd><?= e($product['dimensions']) ?></dd></div>
                    <div class="spec"><dt>Gewicht</dt><dd><?= e($product['weight']) ?></dd></div>
                    <div class="spec"><dt>Categorie</dt><dd><?= e($catName) ?></dd></div>
                </dl>
            </div>
        </div>
    </div>
</section>

<section class="section--tight">
    <div class="container">
        <div class="product-details">
            <div class="glass prose reveal">
                <h2 class="h3" style="font-size:1.5rem">Productomschrijving</h2>
                <p><?= e($product['description']) ?></p>
                <p>Elk product wordt bij Vormlab in Eindhoven geprint en voor verzending met de hand gecontroleerd. Kleine lijntjes in het oppervlak horen bij het 3D-printproces en maken elk exemplaar uniek.</p>
            </div>
            <div class="glass reveal">
                <h2 class="h3" style="font-size:1.5rem;margin-bottom:1.25rem">Specificaties</h2>
                <ul class="checklist" style="margin:0">
                    <li>Materiaal: <?= e($product['material']) ?></li>
                    <li>Afmetingen: <?= e($product['dimensions']) ?></li>
                    <li>Beschikbaar in <?= count($product['colors']) ?> kleuren</li>
                    <li>Geprint in Nederland</li>
                    <li>Op maat mogelijk, neem contact op</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="section" aria-labelledby="related-title">
    <div class="container">
        <div class="section-head reveal">
            <div><h2 class="h2" id="related-title">Bekijk ook</h2></div>
            <a href="<?= e(url('shop')) ?>" class="btn btn--ghost">Alle producten</a>
        </div>
        <div class="product-grid product-grid--4">
            <?php foreach ($related as $product) { require __DIR__ . '/../includes/product-card.php'; } ?>
        </div>
    </div>
</section>

<?php require __DIR__ . '/../includes/footer.php'; ?>
