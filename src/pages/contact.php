<?php
require_once __DIR__ . '/../bootstrap.php';

$page = [
    'title'       => 'Contact opnemen',
    'description' => 'Neem contact op met Vormlab voor vragen over 3D-geprinte producten, bestellingen of printen op maat. Bel, mail of stuur een bericht via het contactformulier.',
    'nav'         => 'contact',
    'path'        => 'contact',
];
$subject = mb_substr(trim((string) ($_GET['onderwerp'] ?? '')), 0, 120);

require __DIR__ . '/../includes/header.php';
?>

<section class="page-head">
    <div class="container">
        <div class="giant" aria-hidden="true"><span class="giant__word">Contact</span></div>
        <div class="page-head__title">
            <ol class="breadcrumbs" aria-label="Kruimelpad">
                <li><a href="<?= e(url()) ?>">Home</a></li>
                <li aria-current="page">Contact</li>
            </ol>
            <h1 class="h2">Neem contact met ons op</h1>
            <p class="lead">Een vraag over een product, een bestelling of een print op maat? Stuur ons een bericht, we reageren binnen één werkdag.</p>
        </div>
    </div>
</section>

<section class="section--tight">
    <div class="container form-layout">
        <div class="form-card glass reveal">
            <form id="contact-form" data-validate data-demo novalidate method="post" action="#" enctype="multipart/form-data">
                <?= csrf_field() ?>
                <h2 class="h3" style="font-size:1.4rem;margin-bottom:1.5rem">Stuur een bericht</h2>
                <div class="form-alert" role="alert" data-form-alert>Niet alle velden zijn juist ingevuld. Controleer de gemarkeerde velden.</div>

                <div class="form-grid">
                    <div class="field">
                        <label for="c-name">Naam <span class="req" aria-hidden="true">*</span></label>
                        <input class="input" type="text" id="c-name" name="naam" autocomplete="name" required maxlength="100">
                        <p class="field__error" id="c-name-error">Vul je naam in.</p>
                    </div>
                    <div class="field">
                        <label for="c-email">E-mailadres <span class="req" aria-hidden="true">*</span></label>
                        <input class="input" type="email" id="c-email" name="email" autocomplete="email" required maxlength="150">
                        <p class="field__error" id="c-email-error">Vul een geldig e-mailadres in, bijvoorbeeld naam@voorbeeld.nl.</p>
                    </div>
                    <div class="field">
                        <label for="c-phone">Telefoonnummer <span class="optional">(optioneel)</span></label>
                        <input class="input" type="tel" id="c-phone" name="telefoon" autocomplete="tel" maxlength="20" data-pattern="^[0-9+\-\s()]{8,20}$">
                        <p class="field__error" id="c-phone-error">Vul een geldig telefoonnummer in.</p>
                    </div>
                    <div class="field">
                        <label for="c-subject">Onderwerp <span class="req" aria-hidden="true">*</span></label>
                        <input class="input" type="text" id="c-subject" name="onderwerp" required maxlength="120" value="<?= e($subject) ?>">
                        <p class="field__error" id="c-subject-error">Vul een onderwerp in.</p>
                    </div>
                    <div class="field field--full">
                        <label for="c-message">Bericht <span class="req" aria-hidden="true">*</span></label>
                        <textarea class="textarea" id="c-message" name="bericht" required minlength="10" maxlength="3000"></textarea>
                        <p class="field__error" id="c-message-error">Schrijf een bericht van minimaal 10 tekens.</p>
                    </div>
                    <div class="field field--full">
                        <span class="label">Bijlage <span class="optional">(optioneel)</span></span>
                        <label class="file">
                            <input type="file" name="bijlage" id="c-file" data-ext="stl,3mf,obj,jpg,jpeg,png,pdf" data-max-mb="20">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 16V4M7 9l5-5 5 5"/><path d="M4 16v3a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-3"/></svg>
                            <span class="file__text" data-file-text>Kies een bestand of sleep het hierheen<span>STL, 3MF, OBJ, JPG, PNG of PDF · max. 20 MB</span></span>
                        </label>
                        <p class="field__error" id="c-file-error">Dit bestandstype of deze bestandsgrootte is niet toegestaan.</p>
                    </div>
                </div>

                <div class="hp" aria-hidden="true">
                    <label for="c-website">Laat dit veld leeg</label>
                    <input type="text" id="c-website" name="website" tabindex="-1" autocomplete="off">
                </div>

                <div class="form-actions">
                    <p>Velden met een <span class="req">*</span> zijn verplicht. We gebruiken je gegevens alleen om je vraag te beantwoorden.</p>
                    <button type="submit" class="btn btn--light btn--lg">Verstuur bericht</button>
                </div>
            </form>

            <div class="form-success" data-form-success tabindex="-1">
                <div class="form-success__icon"><svg viewBox="0 0 24 24"><path d="M5 12.5l4.5 4.5L19 7"/></svg></div>
                <h2 class="h3" style="font-size:1.5rem">Bedankt voor je bericht!</h2>
                <p>We hebben je bericht ontvangen en nemen binnen één werkdag contact met je op.</p>
                <a href="<?= e(url('shop')) ?>" class="btn btn--ghost">Verder winkelen</a>
            </div>
        </div>

        <aside class="info-card glass reveal" aria-labelledby="info-titel">
            <h2 class="h3" id="info-titel" style="font-size:1.4rem">Contactgegevens</h2>
            <ul class="info-list">
                <li>
                    <span class="feature__icon"><svg viewBox="0 0 24 24"><path d="M12 21s-7-6.2-7-11a7 7 0 0 1 14 0c0 4.8-7 11-7 11Z"/><circle cx="12" cy="10" r="2.5"/></svg></span>
                    <div><strong>Adres</strong><span>Strijp-S, Torenallee 20<br>5617 BC Eindhoven</span></div>
                </li>
                <li>
                    <span class="feature__icon"><svg viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg></span>
                    <div><strong>E-mail</strong><a href="mailto:info@vormlab.nl">info@vormlab.nl</a></div>
                </li>
                <li>
                    <span class="feature__icon"><svg viewBox="0 0 24 24"><path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2Z"/></svg></span>
                    <div><strong>Telefoon</strong><a href="tel:+31401234567">040 123 45 67</a></div>
                </li>
                <li>
                    <span class="feature__icon"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg></span>
                    <div><strong>Openingstijden</strong><span>Ma t/m vr: 9:00 – 17:30<br>Za: 10:00 – 14:00 (alleen afhalen)</span></div>
                </li>
            </ul>
            <a href="<?= e(url('offerte')) ?>" class="btn btn--ghost btn--block" style="margin-top:2rem">Liever een offerte aanvragen?</a>
        </aside>
    </div>
</section>

<?php require __DIR__ . '/../includes/footer.php'; ?>
