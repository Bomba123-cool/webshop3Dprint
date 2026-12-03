<?php
require_once __DIR__ . '/../bootstrap.php';

if (current_user()) {
    redirect('account');
}
if (isset($_GET['terug'])) {
    $_SESSION['intended'] = safe_path((string) $_GET['terug']);
}

$email = '';
$error = null;

if (is_post()) {
    $email = input('email', 150);
    $password = (string) ($_POST['password'] ?? '');

    if ($email === '' || $password === '') {
        $error = 'Vul je e-mailadres en wachtwoord in.';
    } else {
        $result = attempt_login($email, $password);
        if (is_array($result)) {
            flash('success', "Welkom terug, {$result['first_name']}!");
            redirect(take_intended());
        }
        $error = $result;
    }
}

$page = [
    'title'       => 'Inloggen',
    'description' => 'Log in op je Vormlab-account om je bestellingen en gegevens te bekijken.',
    'nav'         => 'account',
    'path'        => 'inloggen',
    'noindex'     => true,
];
require __DIR__ . '/../includes/header.php';
?>

<section class="page-head auth-head">
    <div class="container">
        <div class="giant giant--sm" aria-hidden="true"><span class="giant__word">Inloggen</span></div>
    </div>
</section>

<section class="section--tight">
    <div class="container auth">
        <div class="form-card glass">
            <h1 class="h2" style="font-size:2rem">Inloggen</h1>
            <p class="muted" style="margin:.5rem 0 1.75rem">Log in om je bestellingen te bekijken en sneller af te rekenen.</p>

            <?php if ($error): ?><div class="form-alert is-visible" role="alert"><?= e($error) ?></div><?php endif; ?>

            <form method="post" novalidate data-validate>
                <?= csrf_field() ?>
                <div class="form-grid" style="grid-template-columns:1fr">
                    <div class="field">
                        <label for="email">E-mailadres</label>
                        <input class="input" type="email" id="email" name="email" autocomplete="email" required value="<?= e($email) ?>" autofocus>
                        <p class="field__error">Vul een geldig e-mailadres in.</p>
                    </div>
                    <div class="field">
                        <label for="password">Wachtwoord</label>
                        <input class="input" type="password" id="password" name="password" autocomplete="current-password" required>
                        <p class="field__error">Vul je wachtwoord in.</p>
                    </div>
                </div>
                <button type="submit" class="btn btn--light btn--lg btn--block" style="margin-top:1.5rem">Inloggen</button>
            </form>
        </div>

        <div class="info-card glass glass--glow">
            <h2 class="h3" style="font-size:1.4rem">Nog geen account?</h2>
            <ul class="checklist" style="margin:1.5rem 0 2rem">
                <li>Al je bestellingen op één plek</li>
                <li>Adres opgeslagen, sneller afrekenen</li>
                <li>Status van je bestelling volgen</li>
            </ul>
            <a href="<?= e(url('registreren')) ?>" class="btn btn--light btn--block">Account aanmaken</a>
            <p class="muted" style="margin-top:1rem;font-size:.85rem">Je kunt ook zonder account bestellen.</p>
        </div>
    </div>
</section>

<?php require __DIR__ . '/../includes/footer.php'; ?>
