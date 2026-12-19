<section class="hero">
    <div class="hero-inner">
        <div class="hero-text">
            <p class="eyebrow">Elektronikë moderne për çdo ditë</p>
            <h1>Laptopë, smartfonë dhe pajisje gaming në një vend</h1>
            <p>Zgjidhni nga produktet më të reja me çmime transparente në euro. Blerja është e simuluar për qëllime demonstrimi.</p>
            <div class="hero-actions">
                <a href="/shop" class="btn btn-primary">Shiko dyqanin</a>
                <a href="/register" class="btn btn-ghost">Krijo llogari</a>
            </div>
        </div>
        <?php if ($products !== []): ?>
            <div class="hero-gallery" aria-hidden="true">
                <?php foreach (array_slice($products, 0, 3) as $featured): ?>
                    <img src="/product-image/<?= e($featured['slug']) ?>" alt="" loading="lazy">
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<section class="section">
    <h2 class="section-title">Kategoritë</h2>
    <div class="category-grid">
        <?php foreach ($categories as $category): ?>
            <a class="category-tile" href="/shop?category=<?= e($category['slug']) ?>">
                <strong><?= e($category['name']) ?></strong>
                <span><?= e($category['description']) ?></span>
            </a>
        <?php endforeach; ?>
    </div>
</section>

<section class="section">
    <div class="section-head">
        <h2 class="section-title">Produktet e reja</h2>
        <a href="/shop">Të gjitha produktet →</a>
    </div>
    <div class="product-grid">
        <?php foreach ($products as $product): ?>
            <?php include APP_ROOT . '/app/views/partials/product_card.php'; ?>
        <?php endforeach; ?>
    </div>
</section>
