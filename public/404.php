<?php
require_once __DIR__ . '/../src/bootstrap.php';

http_response_code(404);
$page = [
    'title'       => 'Pagina niet gevonden',
    'description' => 'Deze pagina bestaat niet (meer). Ga terug naar de homepage of bekijk de webshop van Vormlab.',
    'nav'         => '',
    'path'        => '',
];

require __DIR__ . '/../src/includes/header.php';
?>

<section class="notfound">
    <div class="container">
        <div class="giant" aria-hidden="true"><span class="giant__word">404</span></div>
        <h1 class="h2">Deze pagina is niet gevonden</h1>
        <p class="lead">De pagina die je zoekt bestaat niet of is verplaatst. Misschien vind je wat je zoekt in de webshop.</p>
        <div class="cta__actions">
            <a href="<?= e(url('shop')) ?>" class="btn btn--light btn--lg">Naar de webshop</a>
            <a href="<?= e(url()) ?>" class="btn btn--ghost btn--lg">Terug naar home</a>
        </div>
    </div>
</section>

<?php require __DIR__ . '/../src/includes/footer.php'; ?>
