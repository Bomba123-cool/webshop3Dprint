<?php
require_once __DIR__ . '/../bootstrap.php';

$page = [
    'title'       => '3D-geprinte producten en 3D-printen op maat',
    'description' => 'Vormlab maakt unieke 3D-geprinte producten voor particulieren en bedrijven: decoratie, praktische hulpmiddelen, reserveonderdelen en printen op maat. Bestel direct online.',
    'nav'         => 'home',
    'path'        => '',
];

$popular = products();
usort($popular, fn($a, $b) => $a['popular'] <=> $b['popular']);
$popular = array_slice($popular, 0, 4);

require __DIR__ . '/../includes/header.php';
?>

<section class="hero">
    <div class="container">
        <div class="giant" aria-hidden="true">
            <span class="giant__accent">Vormlab</span>
            <span class="giant__word">3D Print</span>
        </div>

        <div class="hero__card glass reveal">
            <div>
                <span class="pill"><span class="pill__dot"></span> Nu ook zakelijke series vanaf 10 stuks</span>
                <h1 class="h1">Unieke <span class="text-gradient">3D-geprinte</span> producten, precies zoals jij ze wilt</h1>
                <p class="lead">Vormlab is een 3D-printbedrijf uit Eindhoven. Wij printen decoratieve objecten, praktische hulpmiddelen, reserveonderdelen en gepersonaliseerde producten voor particulieren en bedrijven.</p>
                <div class="hero__actions">
                    <a href="<?= e(url('shop')) ?>" class="btn btn--light btn--lg">Bekijk onze producten</a>
                    <a href="<?= e(url('over-ons')) ?>" class="btn btn--ghost btn--lg">Meer over ons</a>
                </div>
            </div>
            <div class="hero__stats">
                <div class="stat"><strong>2.500+</strong><span>prints geleverd</span></div>
                <div class="stat"><strong>48 u</strong><span>gemiddelde levertijd</span></div>
                <div class="stat"><strong>6</strong><span>materialen op voorraad</span></div>
                <div class="stat"><strong>4,9/5</strong><span>klantbeoordeling</span></div>
                <div class="stat stat--wide">
                    <?= product_visual(find_product('spiraalvaas-helix'), 'Oceaanblauw') ?>
                    <span>Laagdikte vanaf <strong style="display:inline;font-size:1rem;font-weight:500">0,08 mm</strong> voor een strak en glad resultaat.</span>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section" id="diensten" aria-labelledby="diensten-titel">
    <div class="container">
        <div class="section-head section-head--center reveal">
            <div>
                <span class="eyebrow">Onze diensten</span>
                <h2 class="h2" id="diensten-titel">Van kant-en-klaar product tot print op maat</h2>
                <p class="lead">Kies een product uit onze webshop, laat jouw eigen ontwerp printen of werk samen met ons aan prototypes en kleine series.</p>
            </div>
        </div>

        <div class="plans">
            <article class="plan glass reveal">
                <h3 class="plan__name">Webshop</h3>
                <p class="plan__price" data-incl="vanaf €5,95" data-excl="vanaf €4,92">vanaf €5,95</p>
                <p class="plan__desc">Kant-en-klare 3D-geprinte producten, direct te bestellen.</p>
                <ul class="checklist">
                    <li>Decoratie en woonaccessoires</li>
                    <li>Praktische hulpmiddelen</li>
                    <li>Keuze uit meerdere kleuren</li>
                    <li>Verzending binnen 2 werkdagen</li>
                    <li>30 dagen bedenktijd</li>
                </ul>
                <a href="<?= e(url('shop')) ?>" class="btn btn--light">Naar de webshop</a>
            </article>

            <article class="plan glass reveal">
                <h3 class="plan__name">Op maat</h3>
                <p class="plan__price" data-incl="vanaf €14,95" data-excl="vanaf €12,36">vanaf €14,95</p>
                <p class="plan__desc">Jouw eigen ontwerp of idee, geprint in het materiaal van jouw keuze.</p>
                <ul class="checklist">
                    <li>Upload je STL- of 3MF-bestand</li>
                    <li>Gratis advies over materiaal</li>
                    <li>Gepersonaliseerde producten</li>
                    <li>Reserveonderdelen nagemaakt</li>
                    <li>Reactie binnen 24 uur</li>
                </ul>
                <a href="<?= e(url('contact?onderwerp=' . rawurlencode('Print op maat'))) ?>" class="btn btn--light">Neem contact op</a>
            </article>

            <article class="plan glass glass--glow reveal">
                <h3 class="plan__name">Zakelijk</h3>
                <p class="plan__price" data-incl="op aanvraag" data-excl="op aanvraag">op aanvraag</p>
                <p class="plan__desc">Prototypes, kleine series en relatiegeschenken voor bedrijven.</p>
                <ul class="checklist">
                    <li>Snelle prototypes</li>
                    <li>Series vanaf 10 stuks</li>
                    <li>Hulp bij 3D-ontwerp</li>
                    <li>Vaste contactpersoon</li>
                    <li>Betalen op factuur</li>
                </ul>
                <a href="<?= e(url('contact?onderwerp=Zakelijke aanvraag')) ?>" class="btn btn--light">Neem contact op</a>
            </article>
        </div>

        <div class="plans-toggle reveal">
            <label class="switch">
                <input type="checkbox" id="vat-toggle">
                <span class="switch__track"></span>
                <span class="switch__label">Prijzen excl. btw</span>
            </label>
        </div>
    </div>
</section>

<section class="section" aria-labelledby="populair-titel">
    <div class="container">
        <div class="section-head reveal">
            <div>
                <span class="eyebrow">Populair</span>
                <h2 class="h2" id="populair-titel">Populaire producten</h2>
                <p class="lead">Onze best verkochte 3D-prints, allemaal in eigen huis ontworpen en geprint.</p>
            </div>
            <a href="<?= e(url('shop')) ?>" class="btn btn--ghost">Alle producten</a>
        </div>
        <div class="product-grid product-grid--4">
            <?php foreach ($popular as $product) { require __DIR__ . '/../includes/product-card.php'; } ?>
        </div>
    </div>
</section>

<section class="section--tight" aria-label="Materialen">
    <div class="marquee">
        <div class="marquee__track">
            <?php for ($i = 0; $i < 2; $i++): ?>
                <?php foreach (['PLA', 'PETG', 'ABS', 'TPU (flexibel)', 'Resin', 'Nylon', 'Hout-PLA', 'Carbon-PETG'] as $m): ?>
                    <span class="pill"<?= $i ? ' aria-hidden="true"' : '' ?>><span class="pill__dot"></span><?= e($m) ?></span>
                <?php endforeach; ?>
            <?php endfor; ?>
        </div>
    </div>
</section>

<section class="section" aria-labelledby="werkwijze-titel">
    <div class="container">
        <div class="section-head reveal">
            <div>
                <span class="eyebrow">Werkwijze</span>
                <h2 class="h2" id="werkwijze-titel">Zo werkt 3D-printen bij Vormlab</h2>
            </div>
        </div>
        <div class="steps">
            <article class="step glass reveal">
                <h3 class="h3">Kies of upload</h3>
                <p>Kies een product uit de webshop of upload je eigen 3D-model. Geen bestand? Beschrijf je idee, dan denken wij mee.</p>
            </article>
            <article class="step glass reveal">
                <h3 class="h3">Wij printen</h3>
                <p>We controleren je ontwerp, kiezen samen het juiste materiaal en printen het product met de hoogste precisie.</p>
            </article>
            <article class="step glass reveal">
                <h3 class="h3">Snel geleverd</h3>
                <p>Na een kwaliteitscontrole wordt je bestelling zorgvuldig verpakt en binnen gemiddeld 48 uur verzonden.</p>
            </article>
        </div>
    </div>
</section>

<section class="section" aria-labelledby="cta-titel">
    <div class="container">
        <div class="cta glass glass--glow reveal">
            <span class="eyebrow">Iets unieks nodig?</span>
            <h2 class="h2" id="cta-titel">Heb je een idee dat nog niet in de webshop staat?</h2>
            <p class="lead">Stuur ons een bericht met je idee, dan reageren we binnen 24 uur.</p>
            <div class="cta__actions">
                <a href="<?= e(url('contact?onderwerp=' . rawurlencode('Print op maat'))) ?>" class="btn btn--light btn--lg">Neem contact op</a>
                <a href="<?= e(url('over-ons')) ?>" class="btn btn--ghost btn--lg">Meer over ons</a>
            </div>
        </div>
    </div>
</section>

<?php require __DIR__ . '/../includes/footer.php'; ?>
