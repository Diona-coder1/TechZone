<section class="section narrow">
    <?php if ($mode === 'login'): ?>
        <h1 class="page-title">Hyrje</h1>
        <form method="post" action="/login" class="card-form">
            <?= csrf_field() ?>
            <label>Email
                <input type="email" name="email" required maxlength="190" autocomplete="username">
            </label>
            <label>Fjalëkalimi
                <input type="password" name="password" required autocomplete="current-password">
            </label>
            <label class="checkbox">
                <input type="checkbox" name="remember" value="1"> Më mbaj mend në këtë pajisje
            </label>
            <button type="submit" class="btn btn-primary btn-block">Hyr</button>
        </form>
        <p class="muted">Nuk keni llogari? <a href="/register">Regjistrohuni</a></p>
    <?php else: ?>
        <h1 class="page-title">Krijo llogari</h1>
        <form method="post" action="/register" class="card-form">
            <?= csrf_field() ?>
            <label>Emri dhe mbiemri
                <input type="text" name="full_name" required maxlength="120">
            </label>
            <label>Email
                <input type="email" name="email" required maxlength="190" autocomplete="username">
            </label>
            <label>Fjalëkalimi (min. 8 karaktere)
                <input type="password" name="password" required minlength="8" autocomplete="new-password">
            </label>
            <button type="submit" class="btn btn-primary btn-block">Regjistrohu</button>
        </form>
        <p class="muted">Keni llogari? <a href="/login">Hyni</a></p>
    <?php endif; ?>
</section>
