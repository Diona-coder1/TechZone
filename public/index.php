<?php
declare(strict_types=1);

/**
 * Front controller: every request is routed here (see .htaccess).
 */

require __DIR__ . '/../app/bootstrap.php';
require __DIR__ . '/../app/controllers.php';

// Security headers for every response.
header("Content-Security-Policy: default-src 'self'; img-src 'self' data:; style-src 'self'; script-src 'self'; frame-ancestors 'none'; base-uri 'self'; form-action 'self'");
header('X-Frame-Options: DENY');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: strict-origin-when-cross-origin');
header_remove('X-Powered-By');

set_exception_handler(static function (Throwable $exception): void {
    http_response_code(500);
    // Full error details are shown only when APP_DEBUG=1 (off by default).
    if (env('APP_DEBUG', '0') === '1') {
        echo '<pre style="white-space:pre-wrap">' . e((string) $exception) . '</pre>';
    } else {
        echo 'Ndodhi një gabim i brendshëm. Provoni përsëri më vonë.';
    }
});

$method = $_SERVER['REQUEST_METHOD'];
$path = rtrim((string) parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH), '/') ?: '/';

/** [allowed methods, path regex, handler receiving the regex matches] */
$routes = [
    [['GET'], '#^/$#', static fn(array $m) => page_home()],
    [['GET'], '#^/shop$#', static fn(array $m) => page_shop()],
    [['GET'], '#^/product/([a-z0-9-]+)$#', static fn(array $m) => page_product($m[1])],
    [['GET'], '#^/product-image/([a-z0-9-]+)$#', static fn(array $m) => product_image($m[1])],
    [['GET'], '#^/cart$#', static fn(array $m) => page_cart()],
    [['POST'], '#^/cart/add$#', static fn(array $m) => cart_add()],
    [['POST'], '#^/cart/update$#', static fn(array $m) => cart_update()],
    [['POST'], '#^/cart/remove$#', static fn(array $m) => cart_remove()],
    [['POST'], '#^/cart/coupon$#', static fn(array $m) => cart_coupon()],
    [['POST'], '#^/cart/coupon-remove$#', static fn(array $m) => cart_coupon_remove()],
    [['GET'], '#^/checkout$#', static fn(array $m) => page_checkout()],
    [['POST'], '#^/checkout$#', static fn(array $m) => checkout_place()],
    [['GET'], '#^/orders$#', static fn(array $m) => page_orders()],
    [['GET'], '#^/orders/(\d+)$#', static fn(array $m) => page_order((int) $m[1])],
    [['GET'], '#^/profile$#', static fn(array $m) => page_profile()],
    [['POST'], '#^/profile$#', static fn(array $m) => profile_update()],
    [['GET'], '#^/login$#', static fn(array $m) => page_login()],
    [['POST'], '#^/login$#', static fn(array $m) => login_submit()],
    [['GET'], '#^/register$#', static fn(array $m) => page_register()],
    [['POST'], '#^/register$#', static fn(array $m) => register_submit()],
    [['POST'], '#^/logout$#', static fn(array $m) => logout_submit()],
    [['GET'], '#^/admin$#', static fn(array $m) => page_admin()],
    [['POST'], '#^/admin/action$#', static fn(array $m) => admin_action()],
    [['GET'], '#^/api/products$#', static fn(array $m) => api_products()],
    [['GET', 'POST'], '#^/api/profile$#', static fn(array $m) => api_profile()],
];

$pathMatched = false;
foreach ($routes as [$methods, $pattern, $handler]) {
    if (preg_match($pattern, $path, $matches) !== 1) {
        continue;
    }
    $pathMatched = true;
    if (in_array($method, $methods, true)) {
        $handler($matches);
        exit;
    }
}

if ($pathMatched) {
    http_response_code(405);
    render('message', ['title' => 'Metoda nuk lejohet', 'text' => 'Kjo metodë HTTP nuk mbështetet për këtë faqe.']);
} else {
    http_response_code(404);
    render('message', ['title' => 'Faqja nuk u gjet', 'text' => 'Faqja që kërkoni nuk ekziston.']);
}
