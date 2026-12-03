<?php
require_once __DIR__ . '/../bootstrap.php';

$order = find_order((string) ($_GET['nummer'] ?? ''));
if (!$order || !can_view_order($order)) {
    require __DIR__ . '/404.php';
    exit;
}
$user = current_user();

$page = [
    'title'       => 'Bedankt voor je bestelling',
    'description' => 'Je bestelling bij Vormlab is ontvangen.',
    'nav'         => 'cart',
    'path'        => 'bestelling/' . $order['order_number'],
    'noindex'     => true,
];
require __DIR__ . '/../includes/header.php';
?>

<section class="page-head">
    <div class="container">
        <div class="page-head__title order-hero">
            <ol class="steps-nav" aria-label="Stappen">
                <li class="is-done">1. Winkelwagen</li>
                <li class="is-done">2. Gegevens &amp; betalen</li>
                <li class="is-current" aria-current="step">3. Bevestiging</li>
            </ol>
            <div class="form-success__icon"><svg viewBox="0 0 24 24"><path d="M5 12.5l4.5 4.5L19 7"/></svg></div>
            <h1 class="h2">Bedankt voor je bestelling, <?= e($order['first_name']) ?>!</h1>
            <p class="lead">Je bestelnummer is <strong style="color:#fff"><?= e($order['order_number']) ?></strong>. We hebben een bevestiging gestuurd naar <strong style="color:#fff"><?= e($order['email']) ?></strong>.</p>
        </div>
    </div>
</section>

<section class="section--tight">
    <div class="container">
        <?php require __DIR__ . '/../includes/order-details.php'; ?>

        <div class="steps" style="margin-top:1.25rem">
            <article class="step glass">
                <h2 class="h3">We printen je bestelling</h2>
                <p>Je producten worden in onze werkplaats in Eindhoven geprint en gecontroleerd.</p>
            </article>
            <article class="step glass">
                <h2 class="h3"><?= $order['shipping_method'] === 'afhalen' ? 'Klaar om op te halen' : 'Onderweg naar jou' ?></h2>
                <p><?= $order['shipping_method'] === 'afhalen' ? 'Je krijgt een e-mail zodra je bestelling klaarligt.' : 'Je ontvangt een track-and-trace-code zodra het pakket is verzonden.' ?></p>
            </article>
            <article class="step glass">
                <h2 class="h3">Vragen?</h2>
                <p>Mail naar <a class="link" href="mailto:info@vormlab.nl">info@vormlab.nl</a> of bel 040 123 45 67 en vermeld je bestelnummer.</p>
            </article>
        </div>

        <div class="cta__actions" style="margin-top:2rem">
            <a href="<?= e(url('shop')) ?>" class="btn btn--light btn--lg">Verder winkelen</a>
            <?php if ($user): ?>
                <a href="<?= e(url('account')) ?>" class="btn btn--ghost btn--lg">Naar mijn bestellingen</a>
            <?php else: ?>
                <a href="<?= e(url('registreren')) ?>" class="btn btn--ghost btn--lg">Account aanmaken</a>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php require __DIR__ . '/../includes/footer.php'; ?>
