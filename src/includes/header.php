<?php
/**
 * Verwacht $page = [
 *   'title' => 'Paginatitel', 'description' => 'Meta description',
 *   'nav' => 'home|shop|over-ons|contact|offerte|cart|account', 'path' => 'shop', 'og_type' => 'website',
 *   'noindex' => true  (voor winkelwagen, afrekenen en account)
 * ]
 */
$config    = $GLOBALS['config'];
$siteName  = $config['site_name'];
$cartCount = cart_count();
$user      = current_user();
$pageTitle = $page['title'] . ' | ' . $siteName;
$canonical = absolute_url($page['path'] ?? '');
$nav = [
    'home'     => ['Home', ''],
    'shop'     => ['Webshop', 'shop'],
    'over-ons' => ['Over ons', 'over-ons'],
    'contact'  => ['Contact', 'contact'],
];
$active = $page['nav'] ?? '';
?>
<!DOCTYPE html>
<html lang="nl" class="no-js">
<head>
    <meta charset="UTF-8">
    <script>document.documentElement.classList.remove("no-js")</script>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?></title>
    <meta name="description" content="<?= e($page['description']) ?>">
    <link rel="canonical" href="<?= e($canonical) ?>">
    <?php if (!empty($page['noindex'])): ?><meta name="robots" content="noindex, nofollow"><?php endif; ?>
    <meta name="csrf-token" content="<?= e(csrf_token()) ?>">

    <meta property="og:type" content="<?= e($page['og_type'] ?? 'website') ?>">
    <meta property="og:site_name" content="<?= e($siteName) ?>">
    <meta property="og:locale" content="nl_NL">
    <meta property="og:title" content="<?= e($pageTitle) ?>">
    <meta property="og:description" content="<?= e($page['description']) ?>">
    <meta property="og:url" content="<?= e($canonical) ?>">
    <meta property="og:image" content="<?= e(absolute_url('assets/img/og-image.png')) ?>">
    <meta name="twitter:card" content="summary_large_image">

    <meta name="theme-color" content="#050608">
    <link rel="icon" href="<?= e(url('assets/img/favicon.svg')) ?>" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= e(asset('assets/css/style.css')) ?>">
</head>
<body class="<?= e($page['body_class'] ?? '') ?>">
<a class="skip-link" href="#main">Direct naar de inhoud</a>

<div class="bg" aria-hidden="true">
    <div class="bg__glow bg__glow--a"></div>
    <div class="bg__glow bg__glow--b"></div>
    <div class="bg__ribbon">
        <svg viewBox="0 0 1000 1000" preserveAspectRatio="xMidYMid slice">
            <defs>
                <linearGradient id="ribbonDeep" x1="0" y1="1" x2="1" y2="0">
                    <stop offset="0" stop-color="#050b2e"/>
                    <stop offset=".35" stop-color="#0b2a9e"/>
                    <stop offset=".6" stop-color="#1f5bff"/>
                    <stop offset="1" stop-color="#0a1c6b"/>
                </linearGradient>
                <linearGradient id="ribbonLight" x1="0" y1="1" x2="1" y2="0">
                    <stop offset="0" stop-color="#1f5bff" stop-opacity="0"/>
                    <stop offset=".45" stop-color="#6fc3ff"/>
                    <stop offset=".6" stop-color="#e8f7ff"/>
                    <stop offset=".8" stop-color="#3f8cff" stop-opacity=".6"/>
                    <stop offset="1" stop-color="#1f5bff" stop-opacity="0"/>
                </linearGradient>
            </defs>
            <path class="bg__band bg__band--deep" d="M330 1120 C 300 860, 520 760, 520 560 S 330 260, 520 60 S 880 -40, 1000 -80"/>
            <path class="bg__band bg__band--light" d="M300 1100 C 280 870, 470 760, 480 570 S 300 280, 470 80 S 820 -30, 960 -90"/>
        </svg>
    </div>
    <div class="bg__vignette"></div>
    <div class="bg__grain"></div>
</div>

<header class="site-header">
    <a href="<?= e(url()) ?>" class="logo" aria-label="<?= e($siteName) ?> - naar de homepage">
        <svg viewBox="0 0 64 40" aria-hidden="true"><path d="M4 30c8 0 10-20 22-20 9 0 9 9 16 9 6 0 8-6 12-12 4 9 6 21-6 25-9 3-12-6-20-6S16 38 4 30Z" fill="currentColor"/></svg>
        <span><?= e($siteName) ?></span>
    </a>

    <nav class="nav" aria-label="Hoofdmenu">
        <button class="nav__toggle" type="button" aria-expanded="false" aria-controls="nav-links" aria-label="Menu openen">
            <span></span><span></span>
        </button>
        <ul class="nav__links" id="nav-links">
            <?php foreach ($nav as $key => [$label, $path]): ?>
                <li><a href="<?= e(url($path)) ?>"<?= $active === $key ? ' class="is-active" aria-current="page"' : '' ?>><?= e($label) ?></a></li>
            <?php endforeach; ?>
            <li class="nav__mobile-only"><a href="<?= e(url('offerte')) ?>"<?= $active === 'offerte' ? ' class="is-active" aria-current="page"' : '' ?>>Offerte aanvragen</a></li>
        </ul>
        <a href="<?= e(url($user ? 'account' : 'inloggen')) ?>" class="nav__icon<?= $active === 'account' ? ' is-active' : '' ?>"
           aria-label="<?= $user ? 'Mijn account' : 'Inloggen' ?>" title="<?= $user ? 'Mijn account' : 'Inloggen' ?>">
            <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21c1.5-4 4.5-6 8-6s6.5 2 8 6"/></svg>
            <?php if ($user): ?><span class="nav__dot" aria-hidden="true"></span><?php endif; ?>
        </a>
        <a href="<?= e(url('winkelwagen')) ?>" class="nav__icon<?= $active === 'cart' ? ' is-active' : '' ?>" data-cart-link
           aria-label="Winkelwagen, <?= $cartCount ?> <?= $cartCount === 1 ? 'product' : 'producten' ?>" title="Winkelwagen">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 7h14l-1.2 11.2a2 2 0 0 1-2 1.8H8.2a2 2 0 0 1-2-1.8L5 7Z"/><path d="M9 10V6a3 3 0 0 1 6 0v4"/></svg>
            <span class="nav__badge" data-cart-count<?= $cartCount ? '' : ' hidden' ?>><?= $cartCount ?></span>
        </a>
        <a href="<?= e(url('offerte')) ?>" class="btn btn--light btn--sm nav__cta<?= $active === 'offerte' ? ' is-active' : '' ?>">Offerte</a>
    </nav>
</header>

<div class="toasts" aria-live="polite" data-toasts>
    <?php foreach (take_flashes() as $flash): ?>
        <div class="toast toast--<?= e($flash['type']) ?>" role="status"><?= e($flash['message']) ?></div>
    <?php endforeach; ?>
</div>

<main id="main">
