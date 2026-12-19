<?php
declare(strict_types=1);

/**
 * Application bootstrap: configuration, session, database, CSRF, auth and view helpers.
 * Secure defaults are used unless a line is marked SECURITY-GAP (see SECURITY.md).
 */

const APP_ROOT = __DIR__ . '/..';

function env(string $key, string $default = ''): string
{
    $value = getenv($key);
    return ($value === false || $value === '') ? $default : $value;
}

// SECURITY-GAP S-10: debug output is controlled only by APP_DEBUG (default 1 in .env.example).
$appDebug = env('APP_DEBUG', '0') === '1';
ini_set('display_errors', $appDebug ? '1' : '0');
error_reporting(E_ALL);

// SECURITY-GAP S-06: the session cookie is readable by JavaScript (HttpOnly off) and has no SameSite attribute.
// Secure value would be: session.cookie_httponly = 1 and session.cookie_samesite = Lax.
ini_set('session.cookie_httponly', '0');
ini_set('session.use_strict_mode', '1');
session_name('TZSESSID');
session_start();

/** Shared PDO connection. Prepared statements are used everywhere (no string-built SQL with user input). */
function db(): PDO
{
    static $pdo = null;
    if ($pdo === null) {
        $dsn = sprintf('mysql:host=%s;dbname=%s;charset=utf8mb4', env('DB_HOST', 'db'), env('DB_NAME', 'techzone'));
        $pdo = new PDO($dsn, env('DB_USER', 'techzone'), env('DB_PASS', ''), [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    }
    return $pdo;
}

/** HTML-escape for output. */
function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Euro price in Albanian-friendly format, e.g. 1.199,00 €. */
function money(float|string $amount): string
{
    return number_format((float) $amount, 2, ',', '.') . ' €';
}

function redirect(string $path): never
{
    header('Location: ' . $path);
    exit;
}

function flash(string $type, string $message): void
{
    $_SESSION['flash'][] = ['type' => $type, 'message' => $message];
}

function pull_flashes(): array
{
    $items = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $items;
}

/** Returns the CSRF token for the current session, creating it if needed. */
function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="_csrf" value="' . e(csrf_token()) . '">';
}

/** Rejects a POST request whose CSRF token does not match the session token. */
function require_csrf(): void
{
    $sent = $_POST['_csrf'] ?? '';
    if (!is_string($sent) || !hash_equals(csrf_token(), $sent)) {
        http_response_code(419);
        render('message', ['title' => 'Formulari ka skaduar', 'text' => 'Ringarkoni faqen dhe provoni përsëri.']);
        exit;
    }
}

/** Returns the logged-in user (without password hash) or null. */
function current_user(): ?array
{
    static $resolved = false;
    static $user = null;
    if ($resolved) {
        return $user;
    }
    $resolved = true;

    $userId = $_SESSION['user_id'] ?? null;

    if ($userId === null && isset($_COOKIE['tz_remember'])) {
        // SECURITY-GAP S-05: the "remember me" cookie is an unsigned, reversible base64 value
        // containing the user id ("uid:<id>"). It is never checked against the database
        // and it is not cleared on logout, so it can be forged and survives logout.
        $decoded = base64_decode((string) $_COOKIE['tz_remember'], true);
        if ($decoded !== false && preg_match('/^uid:(\d+)$/', $decoded, $m) === 1) {
            $userId = (int) $m[1];
            $_SESSION['user_id'] = $userId;
        }
    }

    if ($userId === null) {
        return null;
    }

    $stmt = db()->prepare('SELECT id, full_name, email, role, phone, address FROM users WHERE id = ?');
    $stmt->execute([(int) $userId]);
    $user = $stmt->fetch() ?: null;
    return $user;
}

function require_login(): array
{
    $user = current_user();
    if ($user === null) {
        flash('warning', 'Ju lutemi identifikohuni për të vazhduar.');
        redirect('/login');
    }
    return $user;
}

function require_admin(): array
{
    $user = require_login();
    if ($user['role'] !== 'admin') {
        http_response_code(403);
        render('message', ['title' => 'Qasje e ndaluar', 'text' => 'Kjo faqe është e rezervuar për administratorët.']);
        exit;
    }
    return $user;
}

/** Renders a view inside the shared layout. */
function render(string $view, array $data = []): void
{
    $viewFile = APP_ROOT . '/app/views/' . $view . '.php';
    $layoutData = $data + [
        'user' => current_user(),
        'flashes' => pull_flashes(),
        'cartCount' => array_sum($_SESSION['cart'] ?? []),
    ];
    extract($layoutData, EXTR_SKIP);
    $pageTitle = $data['title'] ?? 'TechZone';
    include APP_ROOT . '/app/views/layout.php';
}
