<?php

declare(strict_types=1);

function env_value(string $key, ?string $default = null): ?string
{
    $value = getenv($key);
    if ($value === false || $value === '') {
        return $default;
    }

    return $value;
}

$secure_cookie = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';

session_name('secprog_session');
session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'secure' => $secure_cookie,
    'httponly' => true,
    'samesite' => 'Strict',
]);

session_start();

if (empty($_SESSION['initiated'])) {
    session_regenerate_id(true);
    $_SESSION['initiated'] = true;
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

function db(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $host = env_value('DB_HOST', 'db');
    $name = env_value('DB_NAME', 'app');
    $user = env_value('DB_USER', 'app');
    $pass = env_value('DB_PASS', 'app_password');

    $dsn = "mysql:host={$host};dbname={$name};charset=utf8mb4";
    $pdo = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);

    return $pdo;
}

function redis_client(): Redis
{
    static $client = null;
    if ($client instanceof Redis) {
        return $client;
    }

    $host = env_value('REDIS_HOST', 'redis');
    $port = (int) env_value('REDIS_PORT', '6379');

    $client = new Redis();
    $client->connect($host, $port, 1.5);

    return $client;
}

function rate_limit(string $key, int $max, int $window_seconds): bool
{
    $redis = redis_client();
    $current = (int) $redis->incr($key);
    if ($current === 1) {
        $redis->expire($key, $window_seconds);
    }

    return $current <= $max;
}

function csrf_token(): string
{
    return $_SESSION['csrf_token'] ?? '';
}

function verify_csrf(?string $token): bool
{
    if ($token === null) {
        return false;
    }

    $session_token = $_SESSION['csrf_token'] ?? '';

    return $session_token !== '' && hash_equals($session_token, $token);
}

function set_flash(string $type, string $message): void
{
    $_SESSION['flash'][$type] = $message;
}

function get_flash(?string $type = null): ?string
{
    if ($type === null) {
        return null;
    }

    $message = $_SESSION['flash'][$type] ?? null;
    if ($message !== null) {
        unset($_SESSION['flash'][$type]);
    }

    return $message;
}

function current_user(): ?array
{
    if (empty($_SESSION['user_id'])) {
        return null;
    }

    $stmt = db()->prepare('SELECT id, email, created_at, last_login_at FROM users WHERE id = :id');
    $stmt->execute(['id' => $_SESSION['user_id']]);
    $user = $stmt->fetch();

    return $user ?: null;
}

function redirect(string $path): void
{
    header('Location: ' . $path, true, 302);
    exit;
}

function escape(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}