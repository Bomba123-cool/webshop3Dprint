<?php
require_once __DIR__ . '/../bootstrap.php';

$page = [
    'title'       => 'Privacybeleid',
    'description' => 'Lees hoe Vormlab omgaat met je persoonsgegevens bij bestellingen, accounts en contactformulieren.',
    'nav'         => '',
    'path'        => 'privacy',
];
$legal = [
    'h1'    => 'Privacybeleid',
    'intro' => 'Vormlab gaat zorgvuldig om met je persoonsgegevens en houdt zich aan de Algemene verordening gegevensbescherming (AVG).',
    'sections' => [
        'Welke gegevens verzamelen we?' => '<p>Naam, e-mailadres, telefoonnummer (optioneel), bezorgadres, je bestellingen en, als je een account aanmaakt, een versleuteld wachtwoord. Bij het contact- of offerteformulier ook je bericht en eventuele bestanden.</p>',
        'Waarom gebruiken we je gegevens?' => '<ul class="checklist"><li>Om je bestelling te verwerken en te bezorgen</li><li>Om contact met je op te nemen over je bestelling of vraag</li><li>Om je account en bestelgeschiedenis bij te houden</li><li>Om te voldoen aan onze wettelijke administratieplicht</li></ul>',
        'Hoe lang bewaren we je gegevens?' => '<p>Bestelgegevens bewaren we 7 jaar vanwege de fiscale bewaarplicht. Accountgegevens bewaren we tot je je account laat verwijderen. Berichten via het contactformulier bewaren we maximaal 1 jaar.</p>',
        'Delen met anderen' => '<p>We verkopen je gegevens nooit. We delen alleen wat nodig is met PostNL (voor de bezorging) en met onze betaalprovider (voor de betaling).</p>',
        'Cookies' => '<p>We gebruiken alleen een functionele cookie om je winkelwagen en inlogsessie te onthouden. We gebruiken geen tracking- of advertentiecookies.</p>',
        'Beveiliging' => '<p>Wachtwoorden worden versleuteld opgeslagen en zijn ook voor ons niet leesbaar. Formulieren zijn beveiligd tegen misbruik.</p>',
        'Je rechten' => '<p>Je hebt het recht om je gegevens in te zien, te laten aanpassen of te laten verwijderen. Stuur hiervoor een e-mail naar info@vormlab.nl. Ben je het niet eens met hoe we met je gegevens omgaan, dan kun je een klacht indienen bij de Autoriteit Persoonsgegevens.</p>',
    ],
];
require __DIR__ . '/../includes/legal.php';
