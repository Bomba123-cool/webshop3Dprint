<?php
require __DIR__ . '/../src/bootstrap.php';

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

require __DIR__ . '/../src/includes/header.php';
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
                <span class="pill"><span class="pill__dot"></span> Op voorraad · binnen 2 werkdagen verzonden</span>
                <h1 class="h1"><?= e($product['name']) ?></h1>
                <p class="lead"><?= e($product['short']) ?></p>

                <div class="buybox glass">
                    <p class="product__price"><?= price($product['price']) ?><small>incl. btw</small></p>

                    <div class="buybox__row">
                        <span class="buybox__label" id="color-label">Kleur: <strong data-color-name><?= e($firstColor) ?></strong></span>
                        <div class="swatches" role="radiogroup" aria-labelledby="color-label">
                            <?php foreach ($product['colors'] as $name => $hex): ?>
                                <button type="button" class="swatch" role="radio" style="--swatch: <?= e($hex) ?>"
                                        aria-checked="<?= $name === $firstColor ? 'true' : 'false' ?>" aria-label="<?= e($name) ?>" data-color="<?= e($name) ?>"></button>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div class="buybox__actions">
                        <a href="<?= e(url('offerte?product=' . $product['slug'] . '&kleur=' . rawurlencode($firstColor))) ?>" class="btn btn--light btn--lg" data-order-link>Bestelling aanvragen</a>
                        <a href="<?= e(url('contact?onderwerp=' . rawurlencode('Vraag over: ' . $product['name']))) ?>" class="btn btn--ghost btn--lg">Vraag over dit product</a>
                    </div>
                    <p class="buybox__note">Gratis verzending vanaf €50 · 30 dagen bedenktijd · Andere maat of kleur? Vraag het ons.</p>
                </div>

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
                    <li>Op maat mogelijk via een offerte</li>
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
            <?php foreach ($related as $product) { require __DIR__ . '/../src/includes/product-card.php'; } ?>
        </div>
    </div>
</section>

<?php require __DIR__ . '/../src/includes/footer.php'; ?>
