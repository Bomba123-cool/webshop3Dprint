<?php
require_once __DIR__ . '/../bootstrap.php';

$page = [
    'title'       => 'Retourneren',
    'description' => 'Niet tevreden? Bij Vormlab heb je 30 dagen bedenktijd. Lees hoe je een product retourneert.',
    'nav'         => '',
    'path'        => 'retourneren',
];
$legal = [
    'h1'    => 'Retourneren',
    'intro' => 'Niet helemaal tevreden? Je hebt 30 dagen bedenktijd vanaf het moment dat je het product hebt ontvangen.',
    'sections' => [
        'Wat kun je retourneren?' => '<p>Alle producten uit de webshop die niet op maat zijn gemaakt, mits ongebruikt en onbeschadigd. Uitgezonderd zijn gepersonaliseerde producten (zoals naambordjes en sleutelhangers met tekst) en prints van een door jou aangeleverd bestand.</p>',
        'Zo werkt het' => '<ul class="checklist"><li>Meld je retour binnen 30 dagen via info@vormlab.nl en vermeld je bestelnummer</li><li>Verpak het product goed, bij voorkeur in de originele verpakking</li><li>Stuur het pakket naar ons adres of breng het langs in Eindhoven</li><li>Na ontvangst betalen we het bedrag binnen 14 dagen terug</li></ul>',
        'Kosten' => '<p>De kosten voor het terugsturen zijn voor jouw rekening, tenzij het product beschadigd of verkeerd geleverd is. De oorspronkelijke verzendkosten betalen we terug als je de hele bestelling retourneert.</p>',
        'Retouradres' => '<p>Vormlab, t.a.v. Retouren<br>Strijp-S, Torenallee 20<br>5617 BC Eindhoven</p>',
        'Beschadigd of verkeerd product?' => '<p>Neem binnen 14 dagen contact met ons op via de <a class="link" href="' . e(url('contact')) . '">contactpagina</a>, liefst met een foto. We sturen kosteloos een nieuw exemplaar of betalen je terug.</p>',
    ],
];
require __DIR__ . '/../includes/legal.php';
