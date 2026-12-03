<?php
require_once __DIR__ . '/../bootstrap.php';

$user = require_login();
$order = find_order((string) ($_GET['nummer'] ?? ''));
if (!$order || (int) $order['user_id'] !== (int) $user['id']) {
    require __DIR__ . '/404.php';
    exit;
}

$page = [
    'title'       => 'Bestelling ' . $order['order_number'],
    'description' => 'Details van je bestelling bij Vormlab.',
    'nav'         => 'account',
    'path'        => 'account/bestellingen/' . $order['order_number'],
    'noindex'     => true,
];
require __DIR__ . '/../includes/header.php';
?>

<section class="page-head">
    <div class="container">
        <div class="page-head__title">
            <ol class="breadcrumbs" aria-label="Kruimelpad">
                <li><a href="<?= e(url()) ?>">Home</a></li>
                <li><a href="<?= e(url('account')) ?>">Mijn account</a></li>
                <li aria-current="page">Bestelling <?= e($order['order_number']) ?></li>
            </ol>
            <h1 class="h2">Bestelling <?= e($order['order_number']) ?></h1>
            <p class="lead">Geplaatst op <?= e(order_date($order['created_at'])) ?>.</p>
        </div>
    </div>
</section>

<section class="section--tight">
    <div class="container">
        <?php require __DIR__ . '/../includes/order-details.php'; ?>
        <div class="cta__actions" style="margin-top:2rem;justify-content:flex-start">
            <a href="<?= e(url('account')) ?>" class="btn btn--ghost">← Terug naar mijn account</a>
            <a href="<?= e(url('contact?onderwerp=' . rawurlencode('Vraag over bestelling ' . $order['order_number']))) ?>" class="btn btn--ghost">Vraag over deze bestelling</a>
        </div>
    </div>
</section>

<?php require __DIR__ . '/../includes/footer.php'; ?>
