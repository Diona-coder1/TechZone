<?php
declare(strict_types=1);

/**
 * Creates the fictional demo accounts if they do not exist yet (idempotent).
 * Passwords come from the environment (see .env.example) and are stored only as password_hash() values.
 * Run inside the container by docker/php/entrypoint.sh, or manually: php bin/seed-users.php
 */

require __DIR__ . '/../app/bootstrap.php';

$accounts = [
    ['Admin TechZone', 'admin@techzone.test', 'admin', env('DEMO_PASSWORD_ADMIN', 'Admin123!')],
    ['Lind Krasniqi', 'lind.krasniqi@example.test', 'customer', env('DEMO_PASSWORD_CUSTOMER', 'Customer123!')],
    ['Arta Hoxha', 'arta.hoxha@example.test', 'customer', env('DEMO_PASSWORD_CUSTOMER', 'Customer123!')],
];

$check = db()->prepare('SELECT id FROM users WHERE email = ?');
$insert = db()->prepare('INSERT INTO users (full_name, email, password_hash, role) VALUES (?, ?, ?, ?)');

foreach ($accounts as [$name, $email, $role, $password]) {
    $check->execute([$email]);
    if ($check->fetch()) {
        echo "exists: $email\n";
        continue;
    }
    $insert->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT), $role]);
    echo "created: $email ($role)\n";
}
