<?php /** @var array $product */ ?>
<article class="product-card glass reveal"
         data-name="<?= e(mb_strtolower($product['name'] . ' ' . $product['short'])) ?>"
         data-category="<?= e($product['category']) ?>"
         data-material="<?= e($product['material']) ?>"
         data-price="<?= e((string) $product['price']) ?>"
         data-popular="<?= e((string) $product['popular']) ?>">
    <a href="<?= e(url('product/' . $product['slug'])) ?>" class="product-card__media">
        <?= product_visual($product) ?>
    </a>
    <div class="product-card__body">
        <p class="product-card__cat"><?= e(categories()[$product['category']]) ?> · <?= e($product['material']) ?></p>
        <?php if ($product['stock'] <= 0): ?><span class="tag tag--out">Uitverkocht</span><?php elseif ($product['stock'] <= 5): ?><span class="tag tag--low">Nog <?= $product['stock'] ?> op voorraad</span><?php endif; ?>
        <h3 class="product-card__title"><a href="<?= e(url('product/' . $product['slug'])) ?>"><?= e($product['name']) ?></a></h3>
        <p class="product-card__desc"><?= e($product['short']) ?></p>
        <div class="product-card__foot">
            <span class="product-card__price"><?= price($product['price']) ?></span>
            <a href="<?= e(url('product/' . $product['slug'])) ?>" class="btn btn--light btn--sm" aria-label="Bekijk <?= e($product['name']) ?>">Bekijken</a>
        </div>
    </div>
</article>
