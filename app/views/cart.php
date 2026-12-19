<section class="section">
    <h1 class="page-title">Shporta</h1>

    <?php if ($lines === []): ?>
        <p class="empty">Shporta juaj është bosh. <a href="/shop">Shfletoni produktet</a>.</p>
    <?php else: ?>
        <div class="cart-layout">
            <div class="cart-items">
                <form method="post" action="/cart/update">
                    <?= csrf_field() ?>
                    <table class="table">
                        <thead>
                        <tr><th>Produkti</th><th>Çmimi</th><th>Sasia</th><th>Totali</th><th></th></tr>
                        </thead>
                        <tbody>
                        <?php foreach ($lines as $line): ?>
                            <tr>
                                <td class="cart-cell">
                                    <img class="cart-thumb" src="/product-image/<?= e($line['slug']) ?>" alt="" loading="lazy">
                                    <a href="/product/<?= e($line['slug']) ?>"><?= e($line['name']) ?></a>
                                </td>
                                <td><?= money($line['price']) ?></td>
                                <td>
                                    <input class="qty-input" type="number" name="quantities[<?= (int) $line['id'] ?>]"
                                           value="<?= (int) $line['quantity'] ?>" min="1" max="99">
                                </td>
                                <td><?= money($line['line_total']) ?></td>
                                <td>
                                    <button class="btn btn-ghost btn-small" type="submit" form="remove-<?= (int) $line['id'] ?>">Hiq</button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                    <button type="submit" class="btn btn-primary">Përditëso sasinë</button>
                </form>

                <?php foreach ($lines as $line): ?>
                    <form id="remove-<?= (int) $line['id'] ?>" method="post" action="/cart/remove" class="hidden-form">
                        <?= csrf_field() ?>
                        <input type="hidden" name="product_id" value="<?= (int) $line['id'] ?>">
                    </form>
                <?php endforeach; ?>

                <form method="post" action="/cart/coupon" class="coupon-form">
                    <?= csrf_field() ?>
                    <input type="text" name="code" placeholder="Kodi i kuponit" maxlength="40" aria-label="Kodi i kuponit">
                    <button type="submit" class="btn btn-small">Apliko kuponin</button>
                </form>
                <?php if ($totals['applied'] !== []): ?>
                    <ul class="applied-coupons">
                        <?php foreach ($totals['applied'] as $coupon): ?>
                            <li>
                                <?= e($coupon['code']) ?>
                                <form method="post" action="/cart/coupon-remove" class="inline-form">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="code" value="<?= e($coupon['code']) ?>">
                                    <button type="submit" class="btn btn-ghost btn-small">Hiq</button>
                                </form>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>

            <aside class="summary-card">
                <h2>Përmbledhja</h2>
                <dl>
                    <dt>Nëntotali</dt><dd><?= money($totals['subtotal']) ?></dd>
                    <dt>Zbritja</dt><dd>−<?= money($totals['discount']) ?></dd>
                    <dt class="grand">Totali</dt><dd class="grand"><?= money($totals['total']) ?></dd>
                </dl>
                <a href="/checkout" class="btn btn-primary btn-block">Vazhdo te pagesa (simuluar)</a>
            </aside>
        </div>
    <?php endif; ?>
</section>
