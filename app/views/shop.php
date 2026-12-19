<section class="section">
    <h1 class="page-title">Dyqani</h1>

    <form method="get" action="/shop" class="filter-bar">
        <input type="search" name="q" value="<?= e($q) ?>" placeholder="Kërko produkte…" aria-label="Kërko">
        <select name="category" aria-label="Kategoria">
            <option value="">Të gjitha kategoritë</option>
            <?php foreach ($categories as $category): ?>
                <option value="<?= e($category['slug']) ?>" <?= $categorySlug === $category['slug'] ? 'selected' : '' ?>>
                    <?= e($category['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <input type="number" name="min" min="0" step="1" placeholder="Çmimi min €" value="<?= $min !== null ? e((int) $min) : '' ?>">
        <input type="number" name="max" min="0" step="1" placeholder="Çmimi max €" value="<?= $max !== null ? e((int) $max) : '' ?>">
        <select name="sort" aria-label="Renditja">
            <option value="">Më të rejat</option>
            <option value="price_asc" <?= $sort === 'price_asc' ? 'selected' : '' ?>>Çmimi: më i ulëti</option>
            <option value="price_desc" <?= $sort === 'price_desc' ? 'selected' : '' ?>>Çmimi: më i larti</option>
            <option value="name" <?= $sort === 'name' ? 'selected' : '' ?>>Emri</option>
        </select>
        <button type="submit" class="btn btn-primary">Filtro</button>
    </form>

    <?php if ($q !== ''): ?>
        <!-- SECURITY-GAP S-09: the search term is echoed without HTML escaping (reflected XSS).
             Secure version: <?= e($q) ?> -->
        <p class="results-note">Rezultatet për: <?= $q ?></p>
    <?php endif; ?>

    <p class="muted"><?= count($products) ?> produkte</p>

    <div class="product-grid">
        <?php foreach ($products as $product): ?>
            <?php include APP_ROOT . '/app/views/partials/product_card.php'; ?>
        <?php endforeach; ?>
    </div>

    <?php if ($products === []): ?>
        <p class="empty">Nuk u gjet asnjë produkt me këto kritere.</p>
    <?php endif; ?>
</section>
