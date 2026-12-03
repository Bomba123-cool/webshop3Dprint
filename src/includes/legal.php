<?php
/**
 * Gedeelde opmaak voor juridische pagina's.
 * Verwacht $legal = ['h1' => ..., 'intro' => ..., 'sections' => ['Kop' => '<p>HTML</p>', ...]]
 */
require __DIR__ . '/header.php';
$legalPages = ['algemene-voorwaarden' => 'Algemene voorwaarden', 'privacy' => 'Privacybeleid', 'retourneren' => 'Retourneren'];
?>

<section class="page-head">
    <div class="container">
        <div class="page-head__title">
            <ol class="breadcrumbs" aria-label="Kruimelpad">
                <li><a href="<?= e(url()) ?>">Home</a></li>
                <li aria-current="page"><?= e($legal['h1']) ?></li>
            </ol>
            <h1 class="h2"><?= e($legal['h1']) ?></h1>
            <p class="lead"><?= e($legal['intro']) ?></p>
        </div>
    </div>
</section>

<section class="section--tight">
    <div class="container legal">
        <nav class="legal__nav glass" aria-label="Juridische informatie">
            <ul>
                <?php foreach ($legalPages as $path => $label): ?>
                    <li><a href="<?= e(url($path)) ?>"<?= $page['path'] === $path ? ' aria-current="page"' : '' ?>><?= e($label) ?></a></li>
                <?php endforeach; ?>
            </ul>
            <p>Laatst bijgewerkt: 1 december 2026</p>
        </nav>
        <article class="legal__body glass prose">
            <?php $n = 0; foreach ($legal['sections'] as $heading => $html): ?>
                <h2 class="h3"><?= ++$n ?>. <?= e($heading) ?></h2>
                <?= $html ?>
            <?php endforeach; ?>
            <p class="demo-note" style="margin-top:2rem">Deze tekst is opgesteld voor een schoolproject en is geen juridisch advies.</p>
        </article>
    </div>
</section>

<?php require __DIR__ . '/footer.php'; ?>
