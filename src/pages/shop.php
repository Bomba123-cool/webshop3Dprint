<?php
require_once __DIR__ . '/../bootstrap.php';

$page = [
    'title'       => 'Webshop: 3D-geprinte producten kopen',
    'description' => 'Bekijk het assortiment 3D-geprinte producten van Vormlab: decoratie, praktische hulpmiddelen, reserveonderdelen en gepersonaliseerde producten. Filter op categorie, materiaal en prijs.',
    'nav'         => 'shop',
    'path'        => 'shop',
];

$all = products();
usort($all, fn($a, $b) => $a['popular'] <=> $b['popular']);

$catCounts = array_count_values(array_column($all, 'category'));
$materials = array_count_values(array_column($all, 'material'));
ksort($materials);
$maxPrice = (int) ceil(max(array_column($all, 'price')));

require __DIR__ . '/../includes/header.php';
?>

<section class="page-head">
    <div class="container">
        <div class="giant" aria-hidden="true"><span class="giant__word">Shop</span></div>
        <div class="page-head__title">
            <ol class="breadcrumbs" aria-label="Kruimelpad">
                <li><a href="<?= e(url()) ?>">Home</a></li>
                <li aria-current="page">Webshop</li>
            </ol>
            <h1 class="h2">3D-geprinte producten</h1>
            <p class="lead">Unieke prints voor thuis, op kantoor of als vervanging van een kapot onderdeel. Staat jouw product er niet tussen? <a href="<?= e(url('contact?onderwerp=' . rawurlencode('Print op maat'))) ?>" style="color:#fff;text-decoration:underline">Neem contact op</a>.</p>
        </div>
    </div>
</section>

<section class="section--tight" aria-label="Productoverzicht">
    <div class="container">
        <div class="shop" id="shop" data-max-price="<?= $maxPrice ?>">

            <aside class="filters glass" id="filters" aria-label="Filters">
                <div class="filters__close">
                    <h2 class="h3">Filters</h2>
                    <button type="button" class="btn btn--ghost btn--sm" data-filters-close>Sluiten</button>
                </div>

                <div class="filters__group">
                    <label class="filters__title" for="f-search" style="display:block">Zoeken</label>
                    <div class="search">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
                        <input class="input input--pill" type="search" id="f-search" placeholder="Zoek een product…" autocomplete="off">
                    </div>
                </div>

                <fieldset class="filters__group" style="border:0">
                    <legend class="filters__title" style="width:100%">Categorie</legend>
                    <?php foreach (categories() as $slug => $name): ?>
                        <label class="check">
                            <input type="checkbox" name="categorie" value="<?= e($slug) ?>">
                            <?= e($name) ?> <small><?= $catCounts[$slug] ?? 0 ?></small>
                        </label>
                    <?php endforeach; ?>
                </fieldset>

                <fieldset class="filters__group" style="border:0">
                    <legend class="filters__title" style="width:100%">Prijs</legend>
                    <div class="range">
                        <label class="visually-hidden" for="f-min">Minimumprijs</label>
                        <input class="input input--pill" type="number" id="f-min" min="0" max="<?= $maxPrice ?>" step="1" placeholder="van €0" inputmode="numeric">
                        <span>–</span>
                        <label class="visually-hidden" for="f-max">Maximumprijs</label>
                        <input class="input input--pill" type="number" id="f-max" min="0" max="<?= $maxPrice ?>" step="1" placeholder="tot €<?= $maxPrice ?>" inputmode="numeric">
                    </div>
                </fieldset>

                <fieldset class="filters__group" style="border:0">
                    <legend class="filters__title" style="width:100%">Materiaal</legend>
                    <?php foreach ($materials as $material => $count): ?>
                        <label class="check">
                            <input type="checkbox" name="materiaal" value="<?= e($material) ?>">
                            <?= e($material) ?> <small><?= $count ?></small>
                        </label>
                    <?php endforeach; ?>
                </fieldset>

                <button type="button" class="btn btn--light btn--block filters__apply" data-filters-close>Toon resultaten</button>
            </aside>
            <div class="backdrop" data-filters-close></div>

            <div>
                <div class="shop__toolbar">
                    <p class="shop__count" id="shop-count" aria-live="polite"><?= count($all) ?> producten</p>
                    <div class="shop__tools">
                        <button type="button" class="btn btn--ghost btn--sm shop__filter-btn" id="filters-open" aria-controls="filters">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M4 6h16M7 12h10M10 18h4"/></svg>
                            Filters
                        </button>
                        <label class="visually-hidden" for="f-sort">Sorteren</label>
                        <select class="select" id="f-sort">
                            <option value="popular">Populairste eerst</option>
                            <option value="price-asc">Prijs: laag naar hoog</option>
                            <option value="price-desc">Prijs: hoog naar laag</option>
                            <option value="name">Naam: A–Z</option>
                        </select>
                        <button type="button" class="btn btn--light btn--sm" id="filters-reset">Filters wissen</button>
                    </div>
                </div>

                <div class="product-grid" id="product-grid">
                    <?php foreach ($all as $product) { require __DIR__ . '/../includes/product-card.php'; } ?>
                </div>

                <div class="empty glass" id="shop-empty" hidden>
                    <h2 class="h3">Geen producten gevonden</h2>
                    <p>Pas je filters aan of neem contact op voor een print op maat.</p>
                    <a href="<?= e(url('contact?onderwerp=' . rawurlencode('Print op maat'))) ?>" class="btn btn--light">Neem contact op</a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require __DIR__ . '/../includes/footer.php'; ?>
