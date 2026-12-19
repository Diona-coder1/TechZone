<section class="section">
    <h1 class="page-title">Përfundimi i blerjes</h1>
    <p class="muted">Ky checkout është i simuluar. Asnjë pagesë reale nuk kryhet.</p>

    <div class="cart-layout">
        <form method="post" action="/checkout" class="card-form">
            <?= csrf_field() ?>
            <h2>Të dhënat e dërgesës</h2>
            <label>Emri dhe mbiemri
                <input type="text" name="shipping_name" required maxlength="120" value="<?= e($account['full_name']) ?>">
            </label>
            <label>Adresa
                <input type="text" name="shipping_address" required maxlength="255" value="<?= e($account['address'] ?? '') ?>">
            </label>

            <button type="submit" class="btn btn-primary btn-block">Konfirmo porosinë (simuluar)</button>
        </form>

        <aside class="summary-card">
            <h2>Artikujt</h2>
            <ul class="summary-list">
                <?php foreach ($lines as $line): ?>
                    <li><span><?= e($line['name']) ?> × <?= (int) $line['quantity'] ?></span><span><?= money($line['line_total']) ?></span></li>
                <?php endforeach; ?>
            </ul>
            <dl>
                <dt>Nëntotali</dt><dd><?= money($totals['subtotal']) ?></dd>
                <dt>Zbritja</dt><dd>−<?= money($totals['discount']) ?></dd>
                <dt class="grand">Totali</dt><dd class="grand"><?= money($totals['total']) ?></dd>
            </dl>
        </aside>
    </div>
</section>
