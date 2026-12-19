<?php
/** Shared layout. Variables: $pageTitle, $view, $user, $flashes, $cartCount, plus page data. */
$viewFile = APP_ROOT . '/app/views/' . $view . '.php';
?>
<!DOCTYPE html>
<html lang="sq">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?></title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
<header class="site-header">
    <div class="container nav-wrap">
        <a class="brand" href="/">Tech<span>Zone</span></a>
        <button class="nav-toggle" type="button" aria-label="Hap menunë" data-nav-toggle>☰</button>
        <nav class="main-nav" data-nav>
            <a href="/shop">Dyqani</a>
            <a href="/cart" class="cart-link">Shporta <span class="badge"><?= (int) $cartCount ?></span></a>
            <?php if ($user): ?>
                <a href="/orders">Porositë</a>
                <a href="/profile">Profili</a>
                <?php if ($user['role'] === 'admin'): ?>
                    <a href="/admin" class="admin-link">Admin</a>
                <?php endif; ?>
                <form method="post" action="/logout" class="inline-form">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-ghost">Dil</button>
                </form>
            <?php else: ?>
                <a href="/login">Hyrje</a>
                <a href="/register" class="btn btn-small">Regjistrohu</a>
            <?php endif; ?>
        </nav>
    </div>
</header>

<main class="container">
    <?php foreach ($flashes as $flash): ?>
        <div class="alert alert-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
    <?php endforeach; ?>

    <?php include $viewFile; ?>
</main>

<footer class="site-footer">
    <div class="container">
        <p>TechZone – dyqan demonstrues lokal. Pa pagesa reale. Të dhëna fiktive.</p>
    </div>
</footer>
<script src="/assets/js/app.js"></script>
</body>
</html>
