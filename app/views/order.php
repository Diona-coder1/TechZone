<section class="section">
    <h1 class="page-title">Porosia #<?= (int) $order['id'] ?></h1>
    <p class="muted">Data: <?= e($order['created_at']) ?> · Statusi: <span class="status status-<?= e($order['status']) ?>"><?= e($order['status']) ?></span></p>

    <div class="cart-layout">
        <div>
            <table class="table">
                <thead><tr><th>Produkti</th><th>Çmimi</th><th>Sasia</th><th>Totali</th></tr></thead>
                <tbody>
                <?php foreach ($items as $item): ?>
                    <tr>
                        <td><?= e($item['product_name']) ?></td>
                        <td><?= money($item['unit_price']) ?></td>
                        <td><?= (int) $item['quantity'] ?></td>
                        <td><?= money((float) $item['unit_price'] * (int) $item['quantity']) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <aside class="summary-card">
            <h2>Dërgesa</h2>
            <p><?= e($order['shipping_name']) ?><br><?= e($order['shipping_address']) ?></p>
            <dl>
                <dt>Nëntotali</dt><dd><?= money($order['subtotal']) ?></dd>
                <dt>Zbritja</dt><dd>−<?= money($order['discount']) ?></dd>
                <dt class="grand">Totali</dt><dd class="grand"><?= money($order['total']) ?></dd>
            </dl>
            <?php if (!empty($order['coupon_codes'])): ?>
                <p class="muted">Kuponët: <?= e($order['coupon_codes']) ?></p>
            <?php endif; ?>
        </aside>
    </div>
    <p><a href="/orders">← Kthehu te porositë</a></p>
</section>
