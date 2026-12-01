<?php
require __DIR__ . '/../src/bootstrap.php';

$page = [
    'title'       => 'Over ons en onze 3D-printdiensten',
    'description' => 'Maak kennis met Vormlab, het 3D-printbedrijf uit Eindhoven. Lees welke 3D-printdiensten we aanbieden, met welke materialen en technieken we werken en waarom klanten voor ons kiezen.',
    'nav'         => 'over-ons',
    'path'        => 'over-ons',
];

$materials = [
    ['PLA', 'Decoratie, prototypes, naambordjes', 2, 1, 3, 'Biologisch afbreekbaar, veel kleuren'],
    ['PETG', 'Plantenpotten, lampenkappen, onderdelen', 3, 2, 3, 'Sterk, vochtbestendig en voedselveilig'],
    ['ABS', 'Technische onderdelen, klemmen', 3, 3, 2, 'Hittebestendig tot ca. 95 °C'],
    ['TPU', 'Kabelclips, hoesjes, dempers', 2, 1, 2, 'Flexibel en schokabsorberend'],
    ['Resin', 'Miniaturen, sieraden, detailwerk', 1, 1, 3, 'Extreem fijn detail, glad oppervlak'],
    ['Nylon', 'Tandwielen, scharnieren', 3, 3, 2, 'Slijtvast en taai'],
];
$dots = fn(int $n) => '<span class="dots" aria-label="' . $n . ' van 3">' . str_repeat('<i class="on"></i>', $n) . str_repeat('<i></i>', 3 - $n) . '</span>';

require __DIR__ . '/../src/includes/header.php';
?>

<section class="page-head">
    <div class="container">
        <div class="giant" aria-hidden="true"><span class="giant__word">Over ons</span></div>
        <div class="page-head__title">
            <ol class="breadcrumbs" aria-label="Kruimelpad">
                <li><a href="<?= e(url()) ?>">Home</a></li>
                <li aria-current="page">Over ons</li>
            </ol>
            <h1 class="h2">Over Vormlab en onze 3D-printdiensten</h1>
        </div>
    </div>
</section>

<section class="section--tight" aria-labelledby="wie-titel">
    <div class="container split">
        <div class="reveal">
            <span class="eyebrow">Wie zijn we?</span>
            <h2 class="h2" id="wie-titel">Een jong 3D-printbedrijf met oog voor detail</h2>
            <p class="lead" style="margin-top:1.25rem">Vormlab is in 2024 opgericht in Eindhoven door een ondernemer met een passie voor techniek en design. Wat begon met één printer op een zolderkamer, is uitgegroeid tot een werkplaats met tien professionele 3D-printers.</p>
            <p class="lead">Wij geloven dat iedereen toegang moet hebben tot unieke, duurzame producten. Daarom printen we lokaal, op bestelling en zonder onnodige voorraad.</p>
        </div>
        <div class="split__visual glass glass--glow reveal">
            <?= product_visual(find_product('bureaulamp-lumen'), 'IJsblauw') ?>
        </div>
    </div>
</section>

<section class="section" aria-labelledby="wat-titel">
    <div class="container">
        <div class="section-head reveal">
            <div>
                <span class="eyebrow">Wat doen we?</span>
                <h2 class="h2" id="wat-titel">Onze 3D-printdiensten</h2>
                <p class="lead">Van een enkel reserveonderdeel tot een serie van honderden stuks: wij regelen het hele proces, van ontwerp tot levering.</p>
            </div>
        </div>
        <div class="feature-grid">
            <article class="feature glass reveal">
                <div class="feature__icon"><svg viewBox="0 0 24 24"><path d="M3 9l9-6 9 6-9 6-9-6Z"/><path d="M3 9v6l9 6 9-6V9"/></svg></div>
                <h3 class="h3">3D-printen op maat</h3>
                <p>Stuur je eigen STL- of 3MF-bestand en wij printen het in het materiaal en de kleur van jouw keuze.</p>
            </article>
            <article class="feature glass reveal">
                <div class="feature__icon"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="3"/><path d="M12 2v3M12 19v3M2 12h3M19 12h3M4.9 4.9 7 7M17 17l2.1 2.1M4.9 19.1 7 17M17 7l2.1-2.1"/></svg></div>
                <h3 class="h3">Reserveonderdelen</h3>
                <p>Een kapot onderdeel dat nergens meer te koop is? Wij meten het na, modelleren het opnieuw en printen een vervanger.</p>
            </article>
            <article class="feature glass reveal">
                <div class="feature__icon"><svg viewBox="0 0 24 24"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg></div>
                <h3 class="h3">3D-ontwerp</h3>
                <p>Heb je alleen een idee of schets? Onze ontwerpers zetten het om in een printbaar 3D-model.</p>
            </article>
            <article class="feature glass reveal">
                <div class="feature__icon"><svg viewBox="0 0 24 24"><rect x="3" y="7" width="18" height="13" rx="2"/><path d="M8 7V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg></div>
                <h3 class="h3">Zakelijke series</h3>
                <p>Prototypes, kleine productieseries en relatiegeschenken met jouw logo, met staffelkorting vanaf 10 stuks.</p>
            </article>
        </div>
    </div>
</section>

<section class="section" aria-labelledby="materialen-titel">
    <div class="container">
        <div class="section-head reveal">
            <div>
                <span class="eyebrow">Materialen en technieken</span>
                <h2 class="h2" id="materialen-titel">Welke materialen gebruiken we?</h2>
                <p class="lead">We printen voornamelijk met FDM-printers (smeltlaagtechniek) en voor fijn detailwerk met SLA-resinprinters. Zo kiezen we per product de beste techniek.</p>
            </div>
        </div>
        <div class="glass table-wrap reveal">
            <table class="table">
                <caption class="visually-hidden">Overzicht van materialen voor 3D-printen</caption>
                <thead>
                    <tr><th scope="col">Materiaal</th><th scope="col">Toepassing</th><th scope="col">Sterkte</th><th scope="col">Hittebestendig</th><th scope="col">Detail</th><th scope="col">Eigenschap</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($materials as [$name, $use, $strength, $heat, $detail, $prop]): ?>
                        <tr>
                            <td><?= e($name) ?></td>
                            <td><?= e($use) ?></td>
                            <td><?= $dots($strength) ?></td>
                            <td><?= $dots($heat) ?></td>
                            <td><?= $dots($detail) ?></td>
                            <td><?= e($prop) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>

<section class="section" aria-labelledby="waarom-titel">
    <div class="container">
        <div class="section-head section-head--center reveal">
            <div>
                <span class="eyebrow">Waarom Vormlab?</span>
                <h2 class="h2" id="waarom-titel">Waarom klanten voor ons kiezen</h2>
            </div>
        </div>
        <div class="plans">
            <article class="plan glass reveal">
                <h3 class="plan__name">Kwaliteit</h3>
                <p class="plan__desc">Elke print wordt gecontroleerd voordat hij ons pand verlaat.</p>
                <ul class="checklist" style="margin:0">
                    <li>Professionele printers</li>
                    <li>Laagdikte vanaf 0,08 mm</li>
                    <li>Handmatige nabewerking</li>
                </ul>
            </article>
            <article class="plan glass glass--glow reveal">
                <h3 class="plan__name">Persoonlijk</h3>
                <p class="plan__desc">Je hebt direct contact met de maker van je product.</p>
                <ul class="checklist" style="margin:0">
                    <li>Gratis materiaaladvies</li>
                    <li>Offerte binnen 24 uur</li>
                    <li>Digitaal voorbeeld vooraf</li>
                </ul>
            </article>
            <article class="plan glass reveal">
                <h3 class="plan__name">Duurzaam</h3>
                <p class="plan__desc">Lokaal geprint, op bestelling en met zo min mogelijk afval.</p>
                <ul class="checklist" style="margin:0">
                    <li>Geen overproductie</li>
                    <li>Gerecycled filament mogelijk</li>
                    <li>Plasticvrije verpakking</li>
                </ul>
            </article>
        </div>
    </div>
</section>

<section class="section" aria-labelledby="cta-titel">
    <div class="container">
        <div class="cta glass glass--glow reveal">
            <h2 class="h2" id="cta-titel">Klaar om iets unieks te laten printen?</h2>
            <p class="lead">Bekijk ons assortiment of vraag een offerte aan voor een print op maat.</p>
            <div class="cta__actions">
                <a href="<?= e(url('shop')) ?>" class="btn btn--light btn--lg">Bekijk onze producten</a>
                <a href="<?= e(url('offerte')) ?>" class="btn btn--ghost btn--lg">Offerte aanvragen</a>
            </div>
        </div>
    </div>
</section>

<?php require __DIR__ . '/../src/includes/footer.php'; ?>
