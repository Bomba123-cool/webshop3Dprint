<?php
require_once __DIR__ . '/../bootstrap.php';

$page = [
    'title'       => 'Algemene voorwaarden',
    'description' => 'De algemene voorwaarden van Vormlab voor bestellingen in de webshop en 3D-printen op maat.',
    'nav'         => '',
    'path'        => 'algemene-voorwaarden',
];
$legal = [
    'h1'    => 'Algemene voorwaarden',
    'intro' => 'Deze voorwaarden gelden voor alle bestellingen bij Vormlab, zowel uit de webshop als voor 3D-printen op maat.',
    'sections' => [
        'Gegevens van Vormlab' => '<p>Vormlab, Strijp-S, Torenallee 20, 5617 BC Eindhoven. E-mail: info@vormlab.nl, telefoon: 040 123 45 67. KvK 12345678, btw-nummer NL001234567B01.</p>',
        'Toepasselijkheid' => '<p>Deze voorwaarden zijn van toepassing op elk aanbod van Vormlab en op elke overeenkomst die via de website tot stand komt. Door een bestelling te plaatsen ga je akkoord met deze voorwaarden.</p>',
        'Prijzen' => '<p>Alle prijzen zijn in euro’s en inclusief 21% btw. Verzendkosten worden vóór het afronden van de bestelling duidelijk getoond. Kennelijke fouten in prijzen binden Vormlab niet.</p>',
        'De overeenkomst' => '<p>De overeenkomst komt tot stand op het moment dat je de bestelling plaatst en een bevestiging per e-mail ontvangt. Bij een offerte komt de overeenkomst tot stand na jouw schriftelijke akkoord.</p>',
        'Betaling' => '<p>Je kunt betalen met iDEAL, op factuur (binnen 14 dagen) of bij afhalen. Bij betaling op factuur blijft het product eigendom van Vormlab tot het volledige bedrag is betaald.</p>',
        'Levering' => '<p>Producten op voorraad worden binnen 2 werkdagen verzonden. Producten op maat worden geleverd binnen de termijn uit de offerte. Wordt een levertermijn overschreden, dan informeren we je zo snel mogelijk.</p>',
        'Herroepingsrecht' => '<p>Je hebt 30 dagen bedenktijd na ontvangst. Producten die op maat of gepersonaliseerd zijn gemaakt (bijvoorbeeld naambordjes of prints van je eigen bestand) zijn uitgesloten van het herroepingsrecht. Lees meer op de pagina <a class="link" href="' . e(url('retourneren')) . '">Retourneren</a>.</p>',
        'Garantie en klachten' => '<p>Kleine laaglijnen horen bij 3D-printen en vallen niet onder een gebrek. Is een product beschadigd of klopt het niet met de bestelling, meld dit dan binnen 14 dagen via info@vormlab.nl. We zoeken samen naar een oplossing: herstel, vervanging of terugbetaling.</p>',
        'Ontwerpen van klanten' => '<p>Als je een eigen 3D-bestand aanlevert, verklaar je dat je de rechten op dit ontwerp hebt. Vormlab gebruikt je bestand alleen voor het uitvoeren van jouw opdracht.</p>',
        'Toepasselijk recht' => '<p>Op deze voorwaarden is Nederlands recht van toepassing.</p>',
    ],
];
require __DIR__ . '/../includes/legal.php';
