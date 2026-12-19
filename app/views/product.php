<section class="product-detail">
    <div class="product-detail-media">
        <img src="/product-image/<?= e($product['slug']) ?>" alt="<?= e($product['name']) ?>">
    </div>
    <div class="product-detail-info">
        <p class="product-category"><a href="/shop?category=<?= e($product['category_slug']) ?>"><?= e($product['category_name']) ?></a></p>
        <h1><?= e($product['name']) ?></h1>
        <p class="product-brand">Marka: <?= e($product['brand']) ?></p>
        <p class="price-large"><?= money($product['price']) ?></p>
        <p><?= nl2br(e($product['description'])) ?></p>
        <p class="muted"><?= (int) $product['stock'] > 0 ? 'Në stok: ' . (int) $product['stock'] : 'Jashtë stokut' ?></p>

        <?php if ((int) $product['stock'] > 0): ?>
            <form method="post" action="/cart/add" class="add-form">
                <?= csrf_field() ?>
                <input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">
                <label>Sasia
                    <input type="number" name="quantity" value="1" min="1" max="99">
                </label>
                <button type="submit" class="btn btn-primary">Shto në shportë</button>
            </form>
        <?php endif; ?>
    </div>
</section>

<?php if ($related !== []): ?>
    <section class="section">
        <h2 class="section-title">Produkte të ngjashme</h2>
        <div class="product-grid">
            <?php foreach ($related as $item): ?>
                <?php $cardProduct = $item + ['category_name' => $product['category_name']]; ?>
                <?php $product = $cardProduct; ?>
                <?php include APP_ROOT . '/app/views/partials/product_card.php'; ?>
            <?php endforeach; ?>
        </div>
    </section>
<?php endif; ?>
