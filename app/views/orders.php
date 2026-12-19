<section class="section">
    <h1 class="page-title">Porositë e mia</h1>
    <?php if ($orders === []): ?>
        <p class="empty">Ende nuk keni porosi. <a href="/shop">Filloni blerjen</a>.</p>
    <?php else: ?>
        <table class="table">
            <thead><tr><th>Nr.</th><th>Data</th><th>Statusi</th><th>Totali</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($orders as $order): ?>
                <tr>
                    <td>#<?= (int) $order['id'] ?></td>
                    <td><?= e($order['created_at']) ?></td>
                    <td><span class="status status-<?= e($order['status']) ?>"><?= e($order['status']) ?></span></td>
                    <td><?= money($order['total']) ?></td>
                    <td><a href="/orders/<?= (int) $order['id'] ?>">Detajet</a></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</section>
