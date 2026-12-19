<?php
declare(strict_types=1);

/**
 * TechZone security regression tests (HTTP level, run against the local Docker stack).
 *
 * Usage (from the project root, with the stack running):
 *     php tests/security_tests.php
 * Optional environment variables: TZ_BASE_URL (default http://localhost:8080),
 * DEMO_PASSWORD_CUSTOMER (default Customer123!).
 *
 * Two kinds of checks:
 *  - "defence": secure behaviour that must hold now. FAIL = regression. Exit code 1 if any fail.
 *  - "gap":     the secure behaviour that is intentionally missing (SECURITY.md, S-xx).
 *               CONFIRMED-GAP   = the weakness is present (expected in the as-built version).
 *               NOT-REPRODUCED  = the weakness is no longer present (expected after the fix/retest phase).
 *
 * Tests create a few orders and one temporary customer account on the local demo database.
 */

$base = rtrim((string) (getenv('TZ_BASE_URL') ?: 'http://localhost:8080'), '/');
$customerPassword = (string) (getenv('DEMO_PASSWORD_CUSTOMER') ?: 'Customer123!');
$linda = 'lind.krasniqi@example.test';
$arta = 'arta.hoxha@example.test';

/**
 * Sends one HTTP request. Cookies are read from and written to the given cookie-jar file.
 * @return array{status:int, headers:string, body:string, location:?string}
 */
function req(string $method, string $url, string $jar, ?array $form = null, array $headers = [], ?string $rawBody = null): array
{
    $ch = curl_init($url);
    $options = [
        CURLOPT_CUSTOMREQUEST => $method,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HEADER => true,
        CURLOPT_FOLLOWLOCATION => false,
        CURLOPT_COOKIEFILE => $jar,
        CURLOPT_COOKIEJAR => $jar,
        CURLOPT_HTTPHEADER => $headers,
        CURLOPT_TIMEOUT => 20,
    ];
    if ($form !== null) {
        $options[CURLOPT_POSTFIELDS] = http_build_query($form);
    }
    if ($rawBody !== null) {
        $options[CURLOPT_POSTFIELDS] = $rawBody;
    }
    curl_setopt_array($ch, $options);
    $raw = curl_exec($ch);
    if ($raw === false) {
        $message = curl_error($ch);
        curl_close($ch);
        throw new RuntimeException('HTTP request failed: ' . $message);
    }
    $status = (int) curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
    $headerSize = (int) curl_getinfo($ch, CURLINFO_HEADER_SIZE);
    curl_close($ch);

    $headerText = substr($raw, 0, $headerSize);
    preg_match('/^Location:\s*(.+)$/mi', $headerText, $location);
    return [
        'status' => $status,
        'headers' => $headerText,
        'body' => (string) substr($raw, $headerSize),
        'location' => isset($location[1]) ? trim($location[1]) : null,
    ];
}

function new_jar(): string
{
    return (string) tempnam(sys_get_temp_dir(), 'tzjar');
}

/** Reads a cookie value from a Netscape-format cookie jar written by curl. */
function jar_cookie(string $jar, string $name): ?string
{
    foreach (file($jar, FILE_IGNORE_NEW_LINES) ?: [] as $line) {
        $line = (string) preg_replace('/^#HttpOnly_/', '', $line);
        if ($line === '' || str_starts_with($line, '#')) {
            continue;
        }
        $columns = explode("\t", $line);
        if (count($columns) >= 7 && $columns[5] === $name) {
            return $columns[6];
        }
    }
    return null;
}

function csrf_from(string $html): string
{
    preg_match('/name="_csrf" value="([^"]+)"/', $html, $m);
    return $m[1] ?? '';
}

function login_as(string $base, string $jar, string $email, string $password): bool
{
    $page = req('GET', "$base/login", $jar);
    $response = req('POST', "$base/login", $jar, [
        '_csrf' => csrf_from($page['body']),
        'email' => $email,
        'password' => $password,
    ]);
    return $response['location'] !== null && str_contains($response['location'], '/profile');
}

function register_user(string $base, string $jar, string $email, string $password): bool
{
    $page = req('GET', "$base/register", $jar);
    $response = req('POST', "$base/register", $jar, [
        '_csrf' => csrf_from($page['body']),
        'full_name' => 'Test Përdorues',
        'email' => $email,
        'password' => $password,
    ]);
    return $response['location'] !== null && str_contains($response['location'], '/profile');
}

/** Adds a product, checks out with the given shipping data and returns the new order id (or null). */
function purchase(string $base, string $jar, int $productId, ?float $postedPrice = null): ?int
{
    $shop = req('GET', "$base/shop", $jar);
    req('POST', "$base/cart/add", $jar, [
        '_csrf' => csrf_from($shop['body']),
        'product_id' => $productId,
        'quantity' => 1,
    ]);

    $checkout = req('GET', "$base/checkout", $jar);
    if ($checkout['status'] !== 200) {
        return null;
    }
    $form = [
        '_csrf' => csrf_from($checkout['body']),
        'shipping_name' => 'Test Përdorues',
        'shipping_address' => 'Rruga e Testimit 1, Prishtinë',
    ];
    if ($postedPrice !== null) {
        $form["price[$productId]"] = (string) $postedPrice;
    }
    $response = req('POST', "$base/checkout", $jar, $form);
    if ($response['location'] !== null && preg_match('#/orders/(\d+)#', $response['location'], $m) === 1) {
        return (int) $m[1];
    }
    return null;
}

// ---------------------------------------------------------------------------
// Test list: [id, kind, title, closure returning [bool ok, string detail]]
// ---------------------------------------------------------------------------

$tests = [];

$tests[] = ['T-D01', 'defence', 'Anonymous visitor is redirected from order history', function () use ($base) {
    $r = req('GET', "$base/orders", new_jar());
    return [$r['status'] === 302 && str_contains((string) $r['location'], '/login'), "status {$r['status']}"];
}];

$tests[] = ['T-D02', 'defence', 'Customer receives 403 on the admin page', function () use ($base, $linda, $customerPassword) {
    $jar = new_jar();
    login_as($base, $jar, $linda, $customerPassword);
    $r = req('GET', "$base/admin", $jar);
    return [$r['status'] === 403, "status {$r['status']}"];
}];

$tests[] = ['T-D03', 'defence', 'POST without CSRF token is rejected (403)', function () use ($base) {
    $r = req('POST', "$base/cart/add", new_jar(), ['product_id' => 1, 'quantity' => 1]);
    return [$r['status'] === 403, "status {$r['status']}"];
}];

$tests[] = ['T-D04', 'defence', 'GET on a POST-only route returns 405', function () use ($base) {
    $r = req('GET', "$base/cart/add", new_jar());
    return [$r['status'] === 405, "status {$r['status']}"];
}];

$tests[] = ['T-D05', 'defence', 'SQL injection string in search causes no SQL error', function () use ($base) {
    $r = req('GET', "$base/shop?q=" . rawurlencode("' OR '1'='1"), new_jar());
    $clean = $r['status'] === 200 && !str_contains($r['body'], 'SQLSTATE') && !str_contains($r['body'], 'syntax');
    return [$clean, "status {$r['status']}"];
}];

$tests[] = ['T-D06', 'defence', 'Registration rejects a password shorter than 8 characters', function () use ($base) {
    $email = 'tz-short-' . bin2hex(random_bytes(3)) . '@example.test';
    $ok = !register_user($base, new_jar(), $email, 'short');
    return [$ok, 'registration without profile redirect'];
}];

$tests[] = ['T-D07', 'defence', 'Wrong password does not start a session', function () use ($base, $linda) {
    $jar = new_jar();
    $page = req('GET', "$base/login", $jar);
    req('POST', "$base/login", $jar, ['_csrf' => csrf_from($page['body']), 'email' => $linda, 'password' => 'wrong-password']);
    $r = req('GET', "$base/profile", $jar);
    return [$r['status'] === 302, "profile status {$r['status']}"];
}];

$tests[] = ['T-D08', 'defence', 'Unknown product slug returns 404', function () use ($base) {
    $r = req('GET', "$base/product/does-not-exist-123", new_jar());
    return [$r['status'] === 404, "status {$r['status']}"];
}];

$tests[] = ['T-D09', 'defence', 'Unauthenticated JSON profile request returns 401', function () use ($base) {
    $r = req('GET', "$base/api/profile", new_jar());
    return [$r['status'] === 401, "status {$r['status']}"];
}];

$tests[] = ['T-D10', 'defence', 'Unknown coupon code is not applied', function () use ($base) {
    $jar = new_jar();
    $shop = req('GET', "$base/shop", $jar);
    req('POST', "$base/cart/coupon", $jar, ['_csrf' => csrf_from($shop['body']), 'code' => 'NOPE-123']);
    $cart = req('GET', "$base/cart", $jar);
    return [!str_contains($cart['body'], 'applied-coupons'), 'no applied coupon list shown'];
}];

// ---- Gap tests (expected: CONFIRMED-GAP in the as-built version) ----

$tests[] = ['G-S01', 'gap', 'IDOR: customer B must not open order of customer A', function () use ($base, $linda, $arta, $customerPassword) {
    $jarA = new_jar();
    login_as($base, $jarA, $linda, $customerPassword);
    $orderId = purchase($base, $jarA, 3);
    if ($orderId === null) {
        return [true, 'could not create order (check stock)'];
    }
    $jarB = new_jar();
    login_as($base, $jarB, $arta, $customerPassword);
    $r = req('GET', "$base/orders/$orderId", $jarB);
    return [$r['status'] === 404, "order $orderId for other customer: status {$r['status']}"];
}];

$tests[] = ['G-S02', 'gap', 'Customer must not call admin action endpoint', function () use ($base, $linda, $customerPassword) {
    $jar = new_jar();
    login_as($base, $jar, $linda, $customerPassword);
    $page = req('GET', "$base/profile", $jar);
    $r = req('POST', "$base/admin/action", $jar, [
        '_csrf' => csrf_from($page['body']),
        'action' => 'product_toggle',
        'section' => 'products',
        'id' => 999999,
    ]);
    return [$r['status'] === 403, "status {$r['status']} (no product changed: id 999999 does not exist)"];
}];

$tests[] = ['G-S03', 'gap', 'Mass assignment: customer cannot set own role to admin', function () use ($base, $customerPassword) {
    $email = 'tz-mass-' . bin2hex(random_bytes(3)) . '@example.test';
    $jar = new_jar();
    register_user($base, $jar, $email, $customerPassword);
    $r = req('POST', "$base/api/profile", $jar, null,
        ['Content-Type: application/json'], json_encode(['role' => 'admin']));
    $role = json_decode($r['body'], true)['role'] ?? 'unknown';
    return [$role !== 'admin', "role after request: $role"];
}];

$tests[] = ['G-S04', 'gap', 'Session id changes after login (no fixation)', function () use ($base, $linda, $customerPassword) {
    $jar = new_jar();
    req('GET', "$base/login", $jar);
    $before = jar_cookie($jar, 'TZSESSID');
    login_as($base, $jar, $linda, $customerPassword);
    $after = jar_cookie($jar, 'TZSESSID');
    return [$before !== null && $after !== null && $before !== $after, 'session id before/after login compared'];
}];

$tests[] = ['G-S05', 'gap', 'Forged remember-me cookie does not log in', function () use ($base) {
    $forged = base64_encode('uid:1');
    $r = req('GET', "$base/profile", new_jar(), null, ["Cookie: tz_remember=$forged"]);
    return [$r['status'] === 302 && str_contains((string) $r['location'], '/login'), "status {$r['status']}"];
}];

$tests[] = ['G-S06', 'gap', 'Session cookie has the HttpOnly flag', function () use ($base) {
    $r = req('GET', "$base/", new_jar());
    return [preg_match('/^Set-Cookie:.*HttpOnly/mi', $r['headers']) === 1, 'checked Set-Cookie header'];
}];

$tests[] = ['G-S07', 'gap', 'Checkout ignores browser-posted prices', function () use ($base, $linda, $customerPassword) {
    $jar = new_jar();
    login_as($base, $jar, $linda, $customerPassword);
    $orderId = purchase($base, $jar, 3, 0.01);
    if ($orderId === null) {
        return [true, 'could not create order'];
    }
    $r = req('GET', "$base/orders/$orderId", $jar);
    return [!str_contains($r['body'], '0,01 €'), "order $orderId shows posted price 0,01 € : " . (str_contains($r['body'], '0,01 €') ? 'yes' : 'no')];
}];

$tests[] = ['G-S08', 'gap', 'Negative quantity in cart is rejected', function () use ($base) {
    $jar = new_jar();
    $shop = req('GET', "$base/shop", $jar);
    req('POST', "$base/cart/add", $jar, ['_csrf' => csrf_from($shop['body']), 'product_id' => 5, 'quantity' => 1]);
    $cart = req('GET', "$base/cart", $jar);
    req('POST', "$base/cart/update", $jar, ['_csrf' => csrf_from($cart['body']), 'quantities' => [5 => -2]]);
    $after = req('GET', "$base/cart", $jar);
    return [!str_contains($after['body'], 'value="-2"'), 'negative quantity shown in cart: ' . (str_contains($after['body'], 'value="-2"') ? 'yes' : 'no')];
}];

$tests[] = ['G-S09', 'gap', 'Search term is HTML-escaped (reflected input)', function () use ($base) {
    $marker = '<b>test123</b>';
    $r = req('GET', "$base/shop?q=" . rawurlencode($marker), new_jar());
    return [!str_contains($r['body'], $marker), 'marker reflected raw: ' . (str_contains($r['body'], $marker) ? 'yes' : 'no')];
}];

$tests[] = ['G-S11', 'gap', 'Security headers are present (CSP, X-Frame-Options, nosniff)', function () use ($base) {
    $r = req('GET', "$base/", new_jar());
    $all = str_contains($r['headers'], 'Content-Security-Policy')
        && str_contains($r['headers'], 'X-Frame-Options')
        && str_contains($r['headers'], 'X-Content-Type-Options');
    return [$all, 'checked response headers'];
}];

$tests[] = ['G-S12', 'gap', 'The same coupon cannot be applied twice', function () use ($base) {
    $jar = new_jar();
    $shop = req('GET', "$base/shop", $jar);
    req('POST', "$base/cart/add", $jar, ['_csrf' => csrf_from($shop['body']), 'product_id' => 5, 'quantity' => 1]);
    $cart = req('GET', "$base/cart", $jar);
    $token = csrf_from($cart['body']);
    req('POST', "$base/cart/coupon", $jar, ['_csrf' => $token, 'code' => 'WELCOME10']);
    req('POST', "$base/cart/coupon", $jar, ['_csrf' => $token, 'code' => 'WELCOME10']);
    $after = req('GET', "$base/cart", $jar);
    $count = substr_count($after['body'], 'name="code" value="WELCOME10"');
    return [$count <= 1, "WELCOME10 applied $count time(s)"];
}];

$tests[] = ['G-S13', 'gap', 'API does not reflect untrusted Origin with credentials', function () use ($base, $linda, $customerPassword) {
    $jar = new_jar();
    login_as($base, $jar, $linda, $customerPassword);
    $r = req('GET', "$base/api/profile", $jar, null, ['Origin: https://attacker.example.test']);
    return [!str_contains($r['headers'], 'Access-Control-Allow-Origin: https://attacker.example.test'), 'Origin reflected: '
        . (str_contains($r['headers'], 'Access-Control-Allow-Origin: https://attacker.example.test') ? 'yes' : 'no')];
}];

// ---------------------------------------------------------------------------
// Runner
// ---------------------------------------------------------------------------

printf("TechZone security tests against %s\n", $base);
printf("%-7s %-16s %-62s %s\n", 'ID', 'RESULT', 'TEST', 'DETAIL');
echo str_repeat('-', 140) . "\n";

$defenceFailures = 0;
foreach ($tests as [$id, $kind, $title, $closure]) {
    try {
        [$ok, $detail] = $closure();
        if ($kind === 'defence') {
            $result = $ok ? 'PASS' : 'FAIL';
            if (!$ok) {
                $defenceFailures++;
            }
        } else {
            $result = $ok ? 'NOT-REPRODUCED' : 'CONFIRMED-GAP';
        }
    } catch (Throwable $exception) {
        $result = 'ERROR';
        $detail = $exception->getMessage();
        if ($kind === 'defence') {
            $defenceFailures++;
        }
    }
    printf("%-7s %-16s %-62s %s\n", $id, $result, $title, $detail);
}

echo str_repeat('-', 140) . "\n";
printf("Defence failures: %d\n", $defenceFailures);
exit($defenceFailures === 0 ? 0 : 1);
