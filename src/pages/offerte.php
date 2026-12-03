<?php
require_once __DIR__ . '/../bootstrap.php';

$page = [
    'title'       => 'Offerte aanvragen voor 3D-printen op maat',
    'description' => 'Vraag een vrijblijvende offerte aan voor 3D-printen op maat. Upload je STL- of 3MF-bestand, kies materiaal en aantal en ontvang binnen 24 uur een prijs van Vormlab.',
    'nav'         => 'offerte',
    'path'        => 'offerte',
];

$fromProduct = find_product((string) ($_GET['product'] ?? ''));
$fromColor   = (string) ($_GET['kleur'] ?? '');
$prefill = '';
if ($fromProduct) {
    $prefill = 'Ik wil graag het product "' . $fromProduct['name'] . '" bestellen'
        . (isset($fromProduct['colors'][$fromColor]) ? ' in de kleur ' . $fromColor : '') . '.';
}
$materials = ['Geen voorkeur / advies gewenst', 'PLA', 'PETG', 'ABS', 'TPU (flexibel)', 'Resin', 'Nylon'];

require __DIR__ . '/../includes/header.php';
?>

<section class="page-head">
    <div class="container">
        <div class="giant" aria-hidden="true"><span class="giant__word">Offerte</span></div>
        <div class="page-head__title">
            <ol class="breadcrumbs" aria-label="Kruimelpad">
                <li><a href="<?= e(url()) ?>">Home</a></li>
                <li aria-current="page">Offerte aanvragen</li>
            </ol>
            <h1 class="h2">Offerte aanvragen voor een 3D-print op maat</h1>
            <p class="lead">Staat jouw product niet in de webshop? Beschrijf wat je wilt laten printen of upload je 3D-bestand. Je ontvangt binnen 24 uur een vrijblijvende offerte.</p>
        </div>
    </div>
</section>

<section class="section--tight">
    <div class="container form-layout">
        <div class="form-card glass reveal">
            <form id="quote-form" data-validate data-demo novalidate method="post" action="#" enctype="multipart/form-data">
                <?= csrf_field() ?>
                <div class="form-alert" role="alert" data-form-alert>Niet alle velden zijn juist ingevuld. Controleer de gemarkeerde velden.</div>

                <h2 class="h3" style="font-size:1.25rem;margin-bottom:1.25rem">1. Jouw gegevens</h2>
                <div class="form-grid">
                    <div class="field">
                        <label for="q-name">Naam <span class="req" aria-hidden="true">*</span></label>
                        <input class="input" type="text" id="q-name" name="naam" autocomplete="name" required maxlength="100">
                        <p class="field__error" id="q-name-error">Vul je naam in.</p>
                    </div>
                    <div class="field">
                        <label for="q-company">Bedrijfsnaam <span class="optional">(optioneel)</span></label>
                        <input class="input" type="text" id="q-company" name="bedrijf" autocomplete="organization" maxlength="100">
                    </div>
                    <div class="field">
                        <label for="q-email">E-mailadres <span class="req" aria-hidden="true">*</span></label>
                        <input class="input" type="email" id="q-email" name="email" autocomplete="email" required maxlength="150">
                        <p class="field__error" id="q-email-error">Vul een geldig e-mailadres in, bijvoorbeeld naam@voorbeeld.nl.</p>
                    </div>
                    <div class="field">
                        <label for="q-phone">Telefoonnummer <span class="optional">(optioneel)</span></label>
                        <input class="input" type="tel" id="q-phone" name="telefoon" autocomplete="tel" maxlength="20" data-pattern="^[0-9+\-\s()]{8,20}$">
                        <p class="field__error" id="q-phone-error">Vul een geldig telefoonnummer in.</p>
                    </div>
                </div>

                <h2 class="h3" style="font-size:1.25rem;margin:2.25rem 0 1.25rem">2. Jouw print</h2>
                <div class="form-grid">
                    <div class="field field--full">
                        <label for="q-description">Omschrijving van de gewenste print <span class="req" aria-hidden="true">*</span></label>
                        <textarea class="textarea" id="q-description" name="omschrijving" required minlength="20" maxlength="3000" placeholder="Bijvoorbeeld: een vervangend knopje voor mijn wasmachine, ongeveer 3 cm breed…"><?= e($prefill) ?></textarea>
                        <p class="field__error" id="q-description-error">Beschrijf je print in minimaal 20 tekens.</p>
                    </div>
                    <div class="field">
                        <label for="q-size">Gewenste afmetingen <span class="optional">(optioneel)</span></label>
                        <input class="input" type="text" id="q-size" name="afmetingen" maxlength="60" placeholder="bijv. 10 × 5 × 3 cm" value="<?= $fromProduct ? e($fromProduct['dimensions']) : '' ?>">
                    </div>
                    <div class="field">
                        <label for="q-qty">Aantal stuks <span class="req" aria-hidden="true">*</span></label>
                        <input class="input" type="number" id="q-qty" name="aantal" required min="1" max="10000" step="1" value="1" inputmode="numeric">
                        <p class="field__error" id="q-qty-error">Vul een aantal in tussen 1 en 10.000.</p>
                    </div>
                    <div class="field field--full">
                        <label for="q-material">Materiaalvoorkeur</label>
                        <select class="select" id="q-material" name="materiaal">
                            <?php foreach ($materials as $m): ?>
                                <option<?= $fromProduct && $fromProduct['material'] === $m ? ' selected' : '' ?>><?= e($m) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <p class="field__hint">Twijfel je? Kies "advies gewenst", dan adviseren wij het beste materiaal. Bekijk ook ons <a href="<?= e(url('over-ons#materialen-titel')) ?>" style="text-decoration:underline">materialenoverzicht</a>.</p>
                    </div>
                    <div class="field field--full">
                        <span class="label">3D-bestand <span class="optional">(optioneel)</span></span>
                        <label class="file">
                            <input type="file" name="bestand" id="q-file" accept=".stl,.3mf" data-ext="stl,3mf" data-max-mb="50">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 9l9-6 9 6-9 6-9-6Z"/><path d="M3 9v6l9 6 9-6V9"/></svg>
                            <span class="file__text" data-file-text>Upload je STL- of 3MF-bestand<span>Klik om te kiezen of sleep het bestand hierheen · max. 50 MB</span></span>
                        </label>
                        <p class="field__error" id="q-file-error">Alleen STL- of 3MF-bestanden tot 50 MB zijn toegestaan.</p>
                    </div>
                </div>

                <div class="hp" aria-hidden="true">
                    <label for="q-website">Laat dit veld leeg</label>
                    <input type="text" id="q-website" name="website" tabindex="-1" autocomplete="off">
                </div>

                <div class="form-actions">
                    <p>Velden met een <span class="req">*</span> zijn verplicht. Een offerte is altijd gratis en vrijblijvend.</p>
                    <button type="submit" class="btn btn--light btn--lg">Offerte aanvragen</button>
                </div>
            </form>

            <div class="form-success" data-form-success tabindex="-1">
                <div class="form-success__icon"><svg viewBox="0 0 24 24"><path d="M5 12.5l4.5 4.5L19 7"/></svg></div>
                <h2 class="h3" style="font-size:1.5rem">Je aanvraag is verstuurd!</h2>
                <p>Bedankt! We bekijken je aanvraag en sturen je binnen 24 uur een vrijblijvende offerte per e-mail.</p>
                <a href="<?= e(url()) ?>" class="btn btn--ghost">Terug naar home</a>
            </div>
        </div>

        <aside class="info-card glass glass--glow reveal" aria-labelledby="hoe-titel">
            <h2 class="h3" id="hoe-titel" style="font-size:1.4rem">Hoe werkt het?</h2>
            <ul class="checklist" style="margin:1.5rem 0 0">
                <li>Je vult het formulier in</li>
                <li>Wij controleren je bestand of idee</li>
                <li>Binnen 24 uur ontvang je een offerte</li>
                <li>Na akkoord starten we met printen</li>
                <li>Levering binnen 3–5 werkdagen</li>
            </ul>
            <p class="muted" style="margin-top:1.75rem;font-size:.9rem">Geen 3D-bestand? Geen probleem. Een foto, schets of het originele onderdeel is vaak al genoeg om een model te maken.</p>
        </aside>
    </div>
</section>

<?php require __DIR__ . '/../includes/footer.php'; ?>
