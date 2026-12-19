<?php /** Product card. Expects $product (row with name, slug, brand, price, stock, category_name). */ ?>
<article class="product-card">
    <a href="/product/<?= e($product['slug']) ?>" class="product-media">
        <img src="/product-image/<?= e($product['slug']) ?>" alt="<?= e($product['name']) ?>" loading="lazy">
    </a>
    <div class="product-body">
        <span class="product-category"><?= e($product['category_name'] ?? '') ?></span>
        <h3><a href="/product/<?= e($product['slug']) ?>"><?= e($product['name']) ?></a></h3>
        <p class="product-brand"><?= e($product['brand']) ?></p>
        <div class="product-foot">
            <strong class="price"><?= money($product['price']) ?></strong>
            <?php if ((int) $product['stock'] > 0): ?>
                <form method="post" action="/cart/add" class="inline-form">
                    <?= csrf_field() ?>
                    <input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">
                    <input type="hidden" name="quantity" value="1">
                    <button type="submit" class="btn btn-small">Shto</button>
                </form>
            <?php else: ?>
                <span class="muted">Jashtë stokut</span>
            <?php endif; ?>
        </div>
    </div>
</article>
