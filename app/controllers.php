<?php
declare(strict_types=1);

/**
 * Request handlers for every route. Each function either renders a view or redirects.
 * Lines marked SECURITY-GAP are intentional, documented weaknesses (see SECURITY.md).
 */

// ---------- small input helpers ----------

function post_str(string $key, int $maxLength = 255): string
{
    $value = $_POST[$key] ?? '';
    return is_string($value) ? trim(mb_substr($value, 0, $maxLength)) : '';
}

function get_str(string $key, int $maxLength = 255): string
{
    $value = $_GET[$key] ?? '';
    return is_string($value) ? trim(mb_substr($value, 0, $maxLength)) : '';
}

function post_int(string $key): int
{
    return isset($_POST[$key]) && is_numeric($_POST[$key]) ? (int) $_POST[$key] : 0;
}

function json_out(mixed $data, int $status = 200): void
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
}

// ---------- catalogue ----------

function page_home(): void
{
    $products = db()->query(
        'SELECT p.*, c.name AS category_name FROM products p JOIN categories c ON c.id = p.category_id
         WHERE p.is_active = 1 ORDER BY p.created_at DESC, p.id DESC LIMIT 8'
    )->fetchAll();
    $categories = db()->query('SELECT * FROM categories ORDER BY name')->fetchAll();
    render('home', ['title' => 'TechZone – Elektronikë', 'products' => $products, 'categories' => $categories]);
}

function page_shop(): void
{
    $q = get_str('q', 100);
    $categorySlug = get_str('category', 80);
    $sort = get_str('sort', 20);
    $min = isset($_GET['min']) && is_numeric($_GET['min']) ? (float) $_GET['min'] : null;
    $max = isset($_GET['max']) && is_numeric($_GET['max']) ? (float) $_GET['max'] : null;

    $where = ['p.is_active = 1'];
    $params = [];
    if ($q !== '') {
        $where[] = '(p.name LIKE ? OR p.brand LIKE ? OR p.description LIKE ?)';
        $like = '%' . $q . '%';
        array_push($params, $like, $like, $like);
    }
    if ($categorySlug !== '') {
        $where[] = 'c.slug = ?';
        $params[] = $categorySlug;
    }
    if ($min !== null) {
        $where[] = 'p.price >= ?';
        $params[] = $min;
    }
    if ($max !== null) {
        $where[] = 'p.price <= ?';
        $params[] = $max;
    }
    $order = match ($sort) {
        'price_asc' => 'p.price ASC',
        'price_desc' => 'p.price DESC',
        'name' => 'p.name ASC',
        default => 'p.created_at DESC, p.id DESC',
    };

    $sql = 'SELECT p.*, c.name AS category_name, c.slug AS category_slug FROM products p
            JOIN categories c ON c.id = p.category_id
            WHERE ' . implode(' AND ', $where) . " ORDER BY $order";
    $stmt = db()->prepare($sql);
    $stmt->execute($params);

    render('shop', [
        'title' => 'Dyqani – TechZone',
        'products' => $stmt->fetchAll(),
        'categories' => db()->query('SELECT * FROM categories ORDER BY name')->fetchAll(),
        'q' => $q,
        'categorySlug' => $categorySlug,
        'sort' => $sort,
        'min' => $min,
        'max' => $max,
    ]);
}

function page_product(string $slug): void
{
    $stmt = db()->prepare(
        'SELECT p.*, c.name AS category_name, c.slug AS category_slug FROM products p
         JOIN categories c ON c.id = p.category_id WHERE p.slug = ? AND p.is_active = 1'
    );
    $stmt->execute([$slug]);
    $product = $stmt->fetch();
    if (!$product) {
        http_response_code(404);
        render('message', ['title' => 'Nuk u gjet', 'text' => 'Produkti i kërkuar nuk ekziston.']);
        return;
    }
    $related = db()->prepare('SELECT * FROM products WHERE category_id = ? AND id <> ? AND is_active = 1 LIMIT 4');
    $related->execute([$product['category_id'], $product['id']]);
    render('product', ['title' => $product['name'] . ' – TechZone', 'product' => $product, 'related' => $related->fetchAll()]);
}

/** Generated SVG product image (no external image hosting). */
function product_image(string $slug): void
{
    $stmt = db()->prepare('SELECT p.name, p.brand, c.slug AS category_slug FROM products p
                           JOIN categories c ON c.id = p.category_id WHERE p.slug = ?');
    $stmt->execute([$slug]);
    $product = $stmt->fetch();
    if (!$product) {
        http_response_code(404);
        exit;
    }
    $palette = [
        'laptops' => '#1e90ff', 'smartphones' => '#00d4ff', 'gaming-accessories' => '#7c4dff',
        'mechanical-keyboards' => '#00e5a0', 'headphones' => '#ff6b9d', 'monitors' => '#ffb020',
        'pc-components' => '#4fc3f7',
    ];
    $accent = $palette[$product['category_slug']] ?? '#1e90ff';
    header('Content-Type: image/svg+xml; charset=utf-8');
    header('Cache-Control: public, max-age=86400');
    echo '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 400 300">'
        . '<defs><linearGradient id="g" x1="0" y1="0" x2="1" y2="1">'
        . '<stop offset="0" stop-color="#0b1a3a"/><stop offset="1" stop-color="#14306b"/></linearGradient></defs>'
        . '<rect width="400" height="300" fill="url(#g)"/>'
        . '<rect x="120" y="70" width="160" height="120" rx="12" fill="none" stroke="' . $accent . '" stroke-width="6"/>'
        . '<circle cx="200" cy="130" r="26" fill="' . $accent . '" opacity="0.85"/>'
        . '<text x="200" y="230" text-anchor="middle" font-family="Arial,sans-serif" font-size="16" fill="#ffffff">'
        . e($product['brand']) . '</text>'
        . '</svg>';
    exit;
}

// ---------- cart ----------

/** Cart lines with product data from the database. Quantities come from the session. */
function cart_lines(): array
{
    $cart = $_SESSION['cart'] ?? [];
    if ($cart === []) {
        return [];
    }
    $ids = array_map('intval', array_keys($cart));
    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    $stmt = db()->prepare("SELECT id, name, slug, price, stock FROM products WHERE is_active = 1 AND id IN ($placeholders)");
    $stmt->execute($ids);

    $lines = [];
    foreach ($stmt->fetchAll() as $product) {
        $quantity = (int) $cart[(int) $product['id']];
        $product['price'] = (float) $product['price'];
        $product['quantity'] = $quantity;
        $product['line_total'] = $product['price'] * $quantity;
        $lines[] = $product;
    }
    return $lines;
}

function find_active_coupon(string $code): ?array
{
    $stmt = db()->prepare(
        'SELECT * FROM coupons WHERE code = ? AND is_active = 1
         AND (expires_at IS NULL OR expires_at > NOW())
         AND (max_uses IS NULL OR used_count < max_uses)'
    );
    $stmt->execute([$code]);
    return $stmt->fetch() ?: null;
}

/** Totals for the given lines (line 'price' may differ from the database price at checkout: see S-07). */
function cart_totals(array $lines): array
{
    $subtotal = 0.0;
    foreach ($lines as $line) {
        $subtotal += (float) $line['price'] * (int) $line['quantity'];
    }

    $discount = 0.0;
    $applied = [];
    foreach ($_SESSION['coupons'] ?? [] as $code) {
        $coupon = find_active_coupon((string) $code);
        if ($coupon === null || $subtotal < (float) $coupon['min_subtotal']) {
            continue;
        }
        $discount += $coupon['discount_type'] === 'percent'
            ? $subtotal * ((float) $coupon['discount_value'] / 100)
            : (float) $coupon['discount_value'];
        $applied[] = $coupon;
    }

    return [
        'subtotal' => $subtotal,
        'discount' => $discount,
        'total' => $subtotal - $discount,
        'applied' => $applied,
    ];
}

function page_cart(): void
{
    $lines = cart_lines();
    render('cart', ['title' => 'Shporta – TechZone', 'lines' => $lines, 'totals' => cart_totals($lines)]);
}

function cart_add(): void
{
    require_csrf();
    $productId = post_int('product_id');
    $quantity = max(1, min(99, post_int('quantity') ?: 1));

    $stmt = db()->prepare('SELECT id, stock FROM products WHERE id = ? AND is_active = 1');
    $stmt->execute([$productId]);
    $product = $stmt->fetch();
    if (!$product) {
        flash('error', 'Produkti nuk u gjet.');
        redirect($_SERVER['HTTP_REFERER'] ?? '/shop');
    }

    $current = (int) ($_SESSION['cart'][$productId] ?? 0);
    if ($current + $quantity > (int) $product['stock']) {
        flash('error', 'Nuk ka sasi të mjaftueshme në stok.');
    } else {
        $_SESSION['cart'][$productId] = $current + $quantity;
        flash('success', 'Produkti u shtua në shportë.');
    }
    redirect('/cart');
}

function cart_update(): void
{
    require_csrf();
    $quantities = $_POST['quantities'] ?? [];
    if (is_array($quantities)) {
        foreach ($quantities as $productId => $quantity) {
            $productId = (int) $productId;
            // SECURITY-GAP S-08: the quantity is only cast to an integer. Zero and negative values
            // are accepted. Secure version: require an integer from 1 to 99 (0 = remove via the remove action).
            $quantity = (int) $quantity;
            if ($quantity === 0) {
                unset($_SESSION['cart'][$productId]);
            } else {
                $_SESSION['cart'][$productId] = $quantity;
            }
        }
    }
    flash('success', 'Shporta u përditësua.');
    redirect('/cart');
}

function cart_remove(): void
{
    require_csrf();
    unset($_SESSION['cart'][post_int('product_id')]);
    flash('success', 'Produkti u hoq nga shporta.');
    redirect('/cart');
}

function cart_coupon(): void
{
    require_csrf();
    $code = strtoupper(post_str('code', 40));
    $coupon = $code === '' ? null : find_active_coupon($code);
    if ($coupon === null) {
        flash('error', 'Kuponi nuk është i vlefshëm ose ka skaduar.');
        redirect('/cart');
    }
    // SECURITY-GAP S-12: the same coupon can be added any number of times (no duplicate check),
    // and every stored code is applied again at checkout.
    // Secure version: reject a code that is already in $_SESSION['coupons'].
    $_SESSION['coupons'][] = $coupon['code'];
    flash('success', 'Kuponi u aplikua.');
    redirect('/cart');
}

function cart_coupon_remove(): void
{
    require_csrf();
    $code = strtoupper(post_str('code', 40));
    $_SESSION['coupons'] = array_values(array_filter(
        $_SESSION['coupons'] ?? [],
        static fn(string $c): bool => $c !== $code
    ));
    flash('success', 'Kuponi u hoq.');
    redirect('/cart');
}

// ---------- checkout and orders ----------

function page_checkout(): void
{
    $user = require_login();
    $lines = cart_lines();
    if ($lines === []) {
        flash('warning', 'Shporta është bosh.');
        redirect('/cart');
    }
    render('checkout', [
        'title' => 'Përfundimi i blerjes – TechZone',
        'lines' => $lines,
        'totals' => cart_totals($lines),
        'account' => $user,
    ]);
}

function checkout_place(): void
{
    $user = require_login();
    require_csrf();

    $name = post_str('shipping_name', 120);
    $address = post_str('shipping_address', 255);
    if ($name === '' || $address === '') {
        flash('error', 'Plotësoni emrin dhe adresën e dërgesës.');
        redirect('/checkout');
    }

    $lines = cart_lines();
    if ($lines === []) {
        flash('warning', 'Shporta është bosh.');
        redirect('/cart');
    }

    // SECURITY-GAP S-07: unit prices posted by the browser replace the database prices.
    // Secure version: always use $product['price'] from the database.
    $postedPrices = $_POST['price'] ?? [];
    if (is_array($postedPrices)) {
        foreach ($lines as &$line) {
            $key = (string) $line['id'];
            if (isset($postedPrices[$key]) && is_numeric($postedPrices[$key])) {
                $line['price'] = (float) $postedPrices[$key];
            }
        }
        unset($line);
    }

    foreach ($lines as $line) {
        if ((int) $line['quantity'] > (int) $line['stock']) {
            flash('error', 'Sasia e kërkuar e "' . $line['name'] . '" tejkalon stokun.');
            redirect('/cart');
        }
    }

    $totals = cart_totals($lines);
    $couponCodes = implode(',', array_column($totals['applied'], 'code'));

    $pdo = db();
    $pdo->beginTransaction();
    try {
        $stmt = $pdo->prepare(
            'INSERT INTO orders (user_id, status, subtotal, discount, total, coupon_codes, shipping_name, shipping_address)
             VALUES (?, "processing", ?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $user['id'], $totals['subtotal'], $totals['discount'], $totals['total'],
            $couponCodes === '' ? null : $couponCodes, $name, $address,
        ]);
        $orderId = (int) $pdo->lastInsertId();

        $itemStmt = $pdo->prepare(
            'INSERT INTO order_items (order_id, product_id, product_name, unit_price, quantity) VALUES (?, ?, ?, ?, ?)'
        );
        $stockStmt = $pdo->prepare('UPDATE products SET stock = stock - ? WHERE id = ?');
        foreach ($lines as $line) {
            $itemStmt->execute([$orderId, $line['id'], $line['name'], $line['price'], $line['quantity']]);
            $stockStmt->execute([$line['quantity'], $line['id']]);
        }

        $couponStmt = $pdo->prepare('UPDATE coupons SET used_count = used_count + 1 WHERE id = ?');
        foreach ($totals['applied'] as $coupon) {
            $couponStmt->execute([$coupon['id']]);
        }
        $pdo->commit();
    } catch (Throwable $exception) {
        $pdo->rollBack();
        throw $exception;
    }

    unset($_SESSION['cart'], $_SESSION['coupons']);
    flash('success', 'Porosia u krijua me sukses (blerje e simuluar).');
    redirect('/orders/' . $orderId);
}

function page_orders(): void
{
    $user = require_login();
    $stmt = db()->prepare('SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC, id DESC');
    $stmt->execute([$user['id']]);
    render('orders', ['title' => 'Porositë e mia – TechZone', 'orders' => $stmt->fetchAll()]);
}

function page_order(int $orderId): void
{
    require_login();
    // SECURITY-GAP S-01: the order is loaded by its id only. The owner is never compared with the
    // logged-in user, so any customer can open any order (IDOR).
    // Secure version: SELECT ... WHERE id = ? AND user_id = ?  (administrators may use a separate query).
    $stmt = db()->prepare('SELECT * FROM orders WHERE id = ?');
    $stmt->execute([$orderId]);
    $order = $stmt->fetch();
    if (!$order) {
        http_response_code(404);
        render('message', ['title' => 'Nuk u gjet', 'text' => 'Porosia nuk ekziston.']);
        return;
    }
    $items = db()->prepare('SELECT * FROM order_items WHERE order_id = ?');
    $items->execute([$orderId]);
    render('order', ['title' => 'Porosia #' . $orderId . ' – TechZone', 'order' => $order, 'items' => $items->fetchAll()]);
}

// ---------- account ----------

function page_profile(): void
{
    $user = require_login();
    render('profile', ['title' => 'Profili im – TechZone', 'account' => $user]);
}

function profile_update(): void
{
    $user = require_login();
    require_csrf();
    $fullName = post_str('full_name', 120);
    $phone = post_str('phone', 40);
    $address = post_str('address', 255);
    if ($fullName === '') {
        flash('error', 'Emri është i detyrueshëm.');
        redirect('/profile');
    }
    $stmt = db()->prepare('UPDATE users SET full_name = ?, phone = ?, address = ? WHERE id = ?');
    $stmt->execute([$fullName, $phone ?: null, $address ?: null, $user['id']]);
    flash('success', 'Profili u përditësua.');
    redirect('/profile');
}

function page_login(): void
{
    if (current_user() !== null) {
        redirect('/profile');
    }
    render('auth', ['title' => 'Hyrje – TechZone', 'mode' => 'login']);
}

function login_submit(): void
{
    require_csrf();
    $email = strtolower(post_str('email', 190));
    $password = (string) ($_POST['password'] ?? '');

    $stmt = db()->prepare('SELECT id, password_hash FROM users WHERE email = ?');
    $stmt->execute([$email]);
    $row = $stmt->fetch();

    if (!$row || !password_verify($password, $row['password_hash'])) {
        flash('error', 'Email ose fjalëkalim i pasaktë.');
        redirect('/login');
    }

    // SECURITY-GAP S-04: the session id is not regenerated after login (session fixation possible).
    // Secure version: session_regenerate_id(true) before storing the user id.
    $_SESSION['user_id'] = (int) $row['id'];

    if (post_str('remember') === '1') {
        // Demonstration of a weak remember-me cookie (see S-05 in current_user()).
        setcookie('tz_remember', base64_encode('uid:' . $row['id']), [
            'expires' => time() + 2592000,
            'path' => '/',
            'httponly' => false,
            'samesite' => 'Lax',
        ]);
    }
    flash('success', 'Mirë se erdhët!');
    redirect('/profile');
}

function page_register(): void
{
    render('auth', ['title' => 'Regjistrimi – TechZone', 'mode' => 'register']);
}

function register_submit(): void
{
    require_csrf();
    $fullName = post_str('full_name', 120);
    $email = strtolower(post_str('email', 190));
    $password = (string) ($_POST['password'] ?? '');

    if ($fullName === '' || filter_var($email, FILTER_VALIDATE_EMAIL) === false || strlen($password) < 8) {
        flash('error', 'Plotësoni emrin, një email të vlefshëm dhe fjalëkalim me të paktën 8 karaktere.');
        redirect('/register');
    }

    $exists = db()->prepare('SELECT id FROM users WHERE email = ?');
    $exists->execute([$email]);
    if ($exists->fetch()) {
        flash('error', 'Ky email është i regjistruar tashmë.');
        redirect('/register');
    }

    $stmt = db()->prepare('INSERT INTO users (full_name, email, password_hash, role) VALUES (?, ?, ?, "customer")');
    $stmt->execute([$fullName, $email, password_hash($password, PASSWORD_DEFAULT)]);
    $_SESSION['user_id'] = (int) db()->lastInsertId();
    flash('success', 'Llogaria u krijua me sukses.');
    redirect('/profile');
}

function logout_submit(): void
{
    require_csrf();
    // SECURITY-GAP S-05 (continued): the remember-me cookie is not cleared, so it keeps working after logout.
    unset($_SESSION['user_id']);
    flash('success', 'Keni dalë nga llogaria.');
    redirect('/');
}

// ---------- JSON API ----------

function api_products(): void
{
    $rows = db()->query(
        'SELECT p.id, p.name, p.slug, p.brand, p.price, p.stock, c.slug AS category
         FROM products p JOIN categories c ON c.id = p.category_id WHERE p.is_active = 1 ORDER BY p.id'
    )->fetchAll();
    json_out($rows);
}

function api_profile(): void
{
    // SECURITY-GAP S-13: any Origin is reflected in Access-Control-Allow-Origin together with
    // Access-Control-Allow-Credentials: true. Secure version: an allow-list of trusted origins only.
    $origin = $_SERVER['HTTP_ORIGIN'] ?? '';
    if ($origin !== '') {
        header('Access-Control-Allow-Origin: ' . $origin);
        header('Access-Control-Allow-Credentials: true');
    }

    $user = current_user();
    if ($user === null) {
        json_out(['error' => 'unauthorized'], 401);
        return;
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $body = json_decode((string) file_get_contents('php://input'), true);
        if (!is_array($body)) {
            json_out(['error' => 'invalid_json'], 400);
            return;
        }

        // SECURITY-GAP S-03: mass assignment. The whitelist below includes "role", so a customer can
        // promote their own account. Secure version: update only full_name, phone and address.
        $allowed = ['full_name', 'phone', 'address', 'role'];
        $sets = [];
        $params = [];
        foreach ($body as $field => $value) {
            if (in_array($field, $allowed, true)) {
                $sets[] = $field . ' = ?';
                $params[] = is_scalar($value) ? (string) $value : '';
            }
        }
        if ($sets !== []) {
            $params[] = $user['id'];
            db()->prepare('UPDATE users SET ' . implode(', ', $sets) . ' WHERE id = ?')->execute($params);
        }
        $user = current_user_fresh((int) $user['id']);
    }

    json_out(['id' => $user['id'], 'full_name' => $user['full_name'], 'email' => $user['email'],
        'role' => $user['role'], 'phone' => $user['phone'], 'address' => $user['address']]);
}

function current_user_fresh(int $id): array
{
    $stmt = db()->prepare('SELECT id, full_name, email, role, phone, address FROM users WHERE id = ?');
    $stmt->execute([$id]);
    return $stmt->fetch() ?: [];
}

// ---------- administration ----------

const ORDER_STATUSES = ['processing', 'shipped', 'delivered', 'cancelled'];

function page_admin(): void
{
    $admin = require_admin();
    $section = get_str('section', 20) ?: 'dashboard';
    $data = ['title' => 'Paneli i administratorit – TechZone', 'section' => $section, 'admin' => $admin];
    $pdo = db();

    if ($section === 'dashboard') {
        $data['stats'] = [
            'customers' => (int) $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'customer'")->fetchColumn(),
            'products' => (int) $pdo->query('SELECT COUNT(*) FROM products WHERE is_active = 1')->fetchColumn(),
            'orders' => (int) $pdo->query('SELECT COUNT(*) FROM orders')->fetchColumn(),
            'revenue' => (float) $pdo->query("SELECT COALESCE(SUM(total), 0) FROM orders WHERE status <> 'cancelled'")->fetchColumn(),
        ];
        $data['recentOrders'] = $pdo->query(
            'SELECT o.*, u.email FROM orders o JOIN users u ON u.id = o.user_id ORDER BY o.created_at DESC, o.id DESC LIMIT 6'
        )->fetchAll();
        $data['topProducts'] = $pdo->query(
            'SELECT oi.product_name, SUM(oi.quantity) AS units FROM order_items oi
             GROUP BY oi.product_name ORDER BY units DESC LIMIT 5'
        )->fetchAll();
    } elseif ($section === 'products') {
        $data['products'] = $pdo->query(
            'SELECT p.*, c.name AS category_name FROM products p JOIN categories c ON c.id = p.category_id ORDER BY p.id'
        )->fetchAll();
        $data['categories'] = $pdo->query('SELECT * FROM categories ORDER BY name')->fetchAll();
        $editId = get_str('edit', 10);
        $data['editing'] = null;
        if ($editId !== '' && ctype_digit($editId)) {
            $stmt = $pdo->prepare('SELECT * FROM products WHERE id = ?');
            $stmt->execute([(int) $editId]);
            $data['editing'] = $stmt->fetch() ?: null;
        }
    } elseif ($section === 'categories') {
        $data['categories'] = $pdo->query(
            'SELECT c.*, (SELECT COUNT(*) FROM products p WHERE p.category_id = c.id) AS product_count
             FROM categories c ORDER BY c.name'
        )->fetchAll();
    } elseif ($section === 'orders') {
        $data['orders'] = $pdo->query(
            'SELECT o.*, u.email FROM orders o JOIN users u ON u.id = o.user_id ORDER BY o.created_at DESC, o.id DESC'
        )->fetchAll();
        $data['statuses'] = ORDER_STATUSES;
    } elseif ($section === 'users') {
        $data['users'] = $pdo->query(
            'SELECT u.id, u.full_name, u.email, u.role, u.created_at,
                    (SELECT COUNT(*) FROM orders o WHERE o.user_id = u.id) AS order_count
             FROM users u ORDER BY u.id'
        )->fetchAll();
    } elseif ($section === 'coupons') {
        $data['coupons'] = $pdo->query('SELECT * FROM coupons ORDER BY id')->fetchAll();
    } else {
        $data['section'] = 'dashboard';
        redirect('/admin');
    }

    render('admin', $data);
}

/**
 * Single endpoint for all admin write operations.
 * SECURITY-GAP S-02: only a login is required, not the administrator role. A customer who knows the
 * action names can change products, orders, roles and coupons.
 * Secure version: require_admin() here, as on the admin page.
 */
function admin_action(): void
{
    require_login();
    require_csrf();

    $action = post_str('action', 40);
    $section = post_str('section', 20) ?: 'dashboard';
    $pdo = db();

    try {
        switch ($action) {
            case 'product_save':
                $id = post_int('id');
                $name = post_str('name', 160);
                $price = is_numeric($_POST['price'] ?? null) ? (float) $_POST['price'] : 0.0;
                $stock = max(0, post_int('stock'));
                $active = post_str('is_active') === '1' ? 1 : 0;
                if ($name === '' || $price <= 0) {
                    throw new RuntimeException('Emri dhe çmimi (> 0) janë të detyrueshëm.');
                }
                if ($id > 0) {
                    $stmt = $pdo->prepare('UPDATE products SET category_id = ?, name = ?, brand = ?, description = ?,
                                           price = ?, stock = ?, is_active = ? WHERE id = ?');
                    $stmt->execute([post_int('category_id'), $name, post_str('brand', 80), post_str('description', 2000),
                                    $price, $stock, $active, $id]);
                } else {
                    $slug = strtolower(trim(preg_replace('/[^a-z0-9]+/i', '-', $name) ?? '', '-'))
                        . '-' . bin2hex(random_bytes(2));
                    $stmt = $pdo->prepare('INSERT INTO products (category_id, name, slug, brand, description, price, stock, is_active)
                                           VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
                    $stmt->execute([post_int('category_id'), $name, $slug, post_str('brand', 80),
                                    post_str('description', 2000), $price, $stock, $active]);
                }
                flash('success', 'Produkti u ruajt.');
                break;

            case 'product_toggle':
                $pdo->prepare('UPDATE products SET is_active = 1 - is_active WHERE id = ?')->execute([post_int('id')]);
                flash('success', 'Statusi i produktit u ndryshua.');
                break;

            case 'category_save':
                $name = post_str('name', 80);
                if ($name === '') {
                    throw new RuntimeException('Emri i kategorisë është i detyrueshëm.');
                }
                $slug = strtolower(trim(preg_replace('/[^a-z0-9]+/i', '-', $name) ?? '', '-'));
                $id = post_int('id');
                if ($id > 0) {
                    $pdo->prepare('UPDATE categories SET name = ?, description = ? WHERE id = ?')
                        ->execute([$name, post_str('description', 255), $id]);
                } else {
                    $pdo->prepare('INSERT INTO categories (name, slug, description) VALUES (?, ?, ?)')
                        ->execute([$name, $slug, post_str('description', 255)]);
                }
                flash('success', 'Kategoria u ruajt.');
                break;

            case 'order_status':
                $status = post_str('status', 20);
                if (!in_array($status, ORDER_STATUSES, true)) {
                    throw new RuntimeException('Status i pavlefshëm.');
                }
                $pdo->prepare('UPDATE orders SET status = ? WHERE id = ?')->execute([$status, post_int('id')]);
                flash('success', 'Statusi i porosisë u përditësua.');
                break;

            case 'user_role':
                $role = post_str('role', 20);
                if (!in_array($role, ['customer', 'admin'], true)) {
                    throw new RuntimeException('Roli i pavlefshëm.');
                }
                $pdo->prepare('UPDATE users SET role = ? WHERE id = ?')->execute([$role, post_int('id')]);
                flash('success', 'Roli u ndryshua.');
                break;

            case 'coupon_save':
                $code = strtoupper(post_str('code', 40));
                $type = post_str('discount_type', 10) === 'fixed' ? 'fixed' : 'percent';
                $value = is_numeric($_POST['discount_value'] ?? null) ? (float) $_POST['discount_value'] : 0.0;
                $minSubtotal = is_numeric($_POST['min_subtotal'] ?? null) ? (float) $_POST['min_subtotal'] : 0.0;
                $maxUses = post_str('max_uses', 10);
                $expires = post_str('expires_at', 19);
                if ($code === '' || $value <= 0) {
                    throw new RuntimeException('Kodi dhe vlera (> 0) janë të detyrueshme.');
                }
                $pdo->prepare(
                    'INSERT INTO coupons (code, discount_type, discount_value, min_subtotal, max_uses, expires_at, is_active)
                     VALUES (?, ?, ?, ?, ?, ?, 1)
                     ON DUPLICATE KEY UPDATE discount_type = VALUES(discount_type), discount_value = VALUES(discount_value),
                     min_subtotal = VALUES(min_subtotal), max_uses = VALUES(max_uses), expires_at = VALUES(expires_at)'
                )->execute([$code, $type, $value, $minSubtotal, ctype_digit($maxUses) ? (int) $maxUses : null,
                            $expires !== '' ? $expires : null]);
                flash('success', 'Kuponi u ruajt.');
                break;

            case 'coupon_toggle':
                $pdo->prepare('UPDATE coupons SET is_active = 1 - is_active WHERE id = ?')->execute([post_int('id')]);
                flash('success', 'Statusi i kuponit u ndryshua.');
                break;

            default:
                flash('error', 'Veprim i panjohur.');
        }
    } catch (RuntimeException $exception) {
        flash('error', $exception->getMessage());
    }

    redirect('/admin?section=' . rawurlencode($section));
}
