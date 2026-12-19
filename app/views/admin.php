<section class="section">
    <h1 class="page-title">Paneli i administratorit</h1>

    <nav class="admin-tabs">
        <?php
        $tabs = ['dashboard' => 'Dashboard', 'products' => 'Produktet', 'categories' => 'Kategoritë',
                 'orders' => 'Porositë', 'users' => 'Përdoruesit', 'coupons' => 'Kuponët'];
        foreach ($tabs as $key => $label): ?>
            <a href="/admin?section=<?= e($key) ?>" class="<?= $section === $key ? 'active' : '' ?>"><?= e($label) ?></a>
        <?php endforeach; ?>
    </nav>

    <?php if ($section === 'dashboard'): ?>
        <div class="stat-grid">
            <div class="stat-card"><span>Klientë</span><strong><?= (int) $stats['customers'] ?></strong></div>
            <div class="stat-card"><span>Produkte aktive</span><strong><?= (int) $stats['products'] ?></strong></div>
            <div class="stat-card"><span>Porosi</span><strong><?= (int) $stats['orders'] ?></strong></div>
            <div class="stat-card"><span>Të ardhura (pa anulimet)</span><strong><?= money($stats['revenue']) ?></strong></div>
        </div>

        <div class="cart-layout">
            <div>
                <h2>Porositë e fundit</h2>
                <table class="table">
                    <thead><tr><th>Nr.</th><th>Klienti</th><th>Statusi</th><th>Totali</th></tr></thead>
                    <tbody>
                    <?php foreach ($recentOrders as $order): ?>
                        <tr>
                            <td>#<?= (int) $order['id'] ?></td>
                            <td><?= e($order['email']) ?></td>
                            <td><span class="status status-<?= e($order['status']) ?>"><?= e($order['status']) ?></span></td>
                            <td><?= money($order['total']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <aside class="summary-card">
                <h2>Produktet më të shitura</h2>
                <ul class="summary-list">
                    <?php foreach ($topProducts as $row): ?>
                        <li><span><?= e($row['product_name']) ?></span><span><?= (int) $row['units'] ?> copë</span></li>
                    <?php endforeach; ?>
                </ul>
            </aside>
        </div>

    <?php elseif ($section === 'products'): ?>
        <table class="table">
            <thead><tr><th>ID</th><th>Emri</th><th>Kategoria</th><th>Çmimi</th><th>Stoku</th><th>Aktiv</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($products as $p): ?>
                <tr>
                    <td><?= (int) $p['id'] ?></td>
                    <td><?= e($p['name']) ?></td>
                    <td><?= e($p['category_name']) ?></td>
                    <td><?= money($p['price']) ?></td>
                    <td><?= (int) $p['stock'] ?></td>
                    <td><?= $p['is_active'] ? 'Po' : 'Jo' ?></td>
                    <td>
                        <a href="/admin?section=products&edit=<?= (int) $p['id'] ?>">Ndrysho</a>
                        <form method="post" action="/admin/action" class="inline-form">
                            <?= csrf_field() ?>
                            <input type="hidden" name="action" value="product_toggle">
                            <input type="hidden" name="section" value="products">
                            <input type="hidden" name="id" value="<?= (int) $p['id'] ?>">
                            <button class="btn btn-ghost btn-small" type="submit"><?= $p['is_active'] ? 'Çaktivizo' : 'Aktivizo' ?></button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>

        <?php $edit = $editing ?? []; ?>
        <h2><?= $edit ? 'Ndrysho produktin #' . (int) $edit['id'] : 'Shto produkt të ri' ?></h2>
        <form method="post" action="/admin/action" class="card-form">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="product_save">
            <input type="hidden" name="section" value="products">
            <input type="hidden" name="id" value="<?= (int) ($edit['id'] ?? 0) ?>">
            <label>Emri <input type="text" name="name" required maxlength="160" value="<?= e($edit['name'] ?? '') ?>"></label>
            <label>Marka <input type="text" name="brand" maxlength="80" value="<?= e($edit['brand'] ?? '') ?>"></label>
            <label>Kategoria
                <select name="category_id">
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= (int) $cat['id'] ?>" <?= (int) ($edit['category_id'] ?? 0) === (int) $cat['id'] ? 'selected' : '' ?>>
                            <?= e($cat['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label>Çmimi (€) <input type="number" name="price" step="0.01" min="0.01" required value="<?= e($edit['price'] ?? '') ?>"></label>
            <label>Stoku <input type="number" name="stock" min="0" value="<?= e($edit['stock'] ?? 0) ?>"></label>
            <label>Përshkrimi <textarea name="description" maxlength="2000"><?= e($edit['description'] ?? '') ?></textarea></label>
            <label class="checkbox"><input type="checkbox" name="is_active" value="1" <?= !isset($edit['is_active']) || $edit['is_active'] ? 'checked' : '' ?>> Aktiv</label>
            <button type="submit" class="btn btn-primary">Ruaj produktin</button>
        </form>

    <?php elseif ($section === 'categories'): ?>
        <table class="table">
            <thead><tr><th>ID</th><th>Emri</th><th>Përshkrimi</th><th>Produkte</th></tr></thead>
            <tbody>
            <?php foreach ($categories as $cat): ?>
                <tr>
                    <td><?= (int) $cat['id'] ?></td>
                    <td><?= e($cat['name']) ?></td>
                    <td><?= e($cat['description']) ?></td>
                    <td><?= (int) $cat['product_count'] ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        <h2>Shto kategori</h2>
        <form method="post" action="/admin/action" class="card-form">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="category_save">
            <input type="hidden" name="section" value="categories">
            <label>Emri <input type="text" name="name" required maxlength="80"></label>
            <label>Përshkrimi <input type="text" name="description" maxlength="255"></label>
            <button type="submit" class="btn btn-primary">Ruaj kategorinë</button>
        </form>

    <?php elseif ($section === 'orders'): ?>
        <table class="table">
            <thead><tr><th>Nr.</th><th>Data</th><th>Klienti</th><th>Totali</th><th>Statusi</th></tr></thead>
            <tbody>
            <?php foreach ($orders as $order): ?>
                <tr>
                    <td><a href="/orders/<?= (int) $order['id'] ?>">#<?= (int) $order['id'] ?></a></td>
                    <td><?= e($order['created_at']) ?></td>
                    <td><?= e($order['email']) ?></td>
                    <td><?= money($order['total']) ?></td>
                    <td>
                        <form method="post" action="/admin/action" class="inline-form">
                            <?= csrf_field() ?>
                            <input type="hidden" name="action" value="order_status">
                            <input type="hidden" name="section" value="orders">
                            <input type="hidden" name="id" value="<?= (int) $order['id'] ?>">
                            <select name="status" aria-label="Statusi">
                                <?php foreach ($statuses as $status): ?>
                                    <option value="<?= e($status) ?>" <?= $order['status'] === $status ? 'selected' : '' ?>><?= e($status) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <button type="submit" class="btn btn-small">Ruaj</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>

    <?php elseif ($section === 'users'): ?>
        <table class="table">
            <thead><tr><th>ID</th><th>Emri</th><th>Email</th><th>Roli</th><th>Porosi</th></tr></thead>
            <tbody>
            <?php foreach ($users as $u): ?>
                <tr>
                    <td><?= (int) $u['id'] ?></td>
                    <td><?= e($u['full_name']) ?></td>
                    <td><?= e($u['email']) ?></td>
                    <td>
                        <form method="post" action="/admin/action" class="inline-form">
                            <?= csrf_field() ?>
                            <input type="hidden" name="action" value="user_role">
                            <input type="hidden" name="section" value="users">
                            <input type="hidden" name="id" value="<?= (int) $u['id'] ?>">
                            <select name="role" aria-label="Roli">
                                <option value="customer" <?= $u['role'] === 'customer' ? 'selected' : '' ?>>customer</option>
                                <option value="admin" <?= $u['role'] === 'admin' ? 'selected' : '' ?>>admin</option>
                            </select>
                            <button type="submit" class="btn btn-small">Ruaj</button>
                        </form>
                    </td>
                    <td><?= (int) $u['order_count'] ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>

    <?php elseif ($section === 'coupons'): ?>
        <table class="table">
            <thead><tr><th>Kodi</th><th>Tipi</th><th>Vlera</th><th>Min.</th><th>Përdorime</th><th>Skadon</th><th>Aktiv</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($coupons as $c): ?>
                <tr>
                    <td><?= e($c['code']) ?></td>
                    <td><?= e($c['discount_type']) ?></td>
                    <td><?= $c['discount_type'] === 'percent' ? e((float) $c['discount_value']) . '%' : money($c['discount_value']) ?></td>
                    <td><?= money($c['min_subtotal']) ?></td>
                    <td><?= (int) $c['used_count'] ?> / <?= $c['max_uses'] === null ? '∞' : (int) $c['max_uses'] ?></td>
                    <td><?= e($c['expires_at'] ?? '—') ?></td>
                    <td><?= $c['is_active'] ? 'Po' : 'Jo' ?></td>
                    <td>
                        <form method="post" action="/admin/action" class="inline-form">
                            <?= csrf_field() ?>
                            <input type="hidden" name="action" value="coupon_toggle">
                            <input type="hidden" name="section" value="coupons">
                            <input type="hidden" name="id" value="<?= (int) $c['id'] ?>">
                            <button class="btn btn-ghost btn-small" type="submit"><?= $c['is_active'] ? 'Çaktivizo' : 'Aktivizo' ?></button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        <h2>Shto ose përditëso kupon</h2>
        <form method="post" action="/admin/action" class="card-form">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="coupon_save">
            <input type="hidden" name="section" value="coupons">
            <label>Kodi <input type="text" name="code" required maxlength="40"></label>
            <label>Tipi
                <select name="discount_type">
                    <option value="percent">Përqindje (%)</option>
                    <option value="fixed">Shumë fikse (€)</option>
                </select>
            </label>
            <label>Vlera <input type="number" name="discount_value" step="0.01" min="0.01" required></label>
            <label>Subtotali minimal (€) <input type="number" name="min_subtotal" step="0.01" min="0" value="0"></label>
            <label>Përdorime maksimale (bosh = pa limit) <input type="number" name="max_uses" min="1"></label>
            <label>Skadon (YYYY-MM-DD HH:MM:SS, bosh = pa skadim) <input type="text" name="expires_at" maxlength="19"></label>
            <button type="submit" class="btn btn-primary">Ruaj kuponin</button>
        </form>
    <?php endif; ?>
</section>
