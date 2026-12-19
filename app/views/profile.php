<section class="section narrow">
    <h1 class="page-title">Profili im</h1>
    <form method="post" action="/profile" class="card-form">
        <?= csrf_field() ?>
        <label>Email
            <input type="email" value="<?= e($account['email']) ?>" disabled>
        </label>
        <label>Roli
            <input type="text" value="<?= e($account['role']) ?>" disabled>
        </label>
        <label>Emri dhe mbiemri
            <input type="text" name="full_name" required maxlength="120" value="<?= e($account['full_name']) ?>">
        </label>
        <label>Telefoni
            <input type="tel" name="phone" maxlength="40" value="<?= e($account['phone'] ?? '') ?>">
        </label>
        <label>Adresa
            <input type="text" name="address" maxlength="255" value="<?= e($account['address'] ?? '') ?>">
        </label>
        <button type="submit" class="btn btn-primary">Ruaj ndryshimet</button>
    </form>
</section>
