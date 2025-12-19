<?php

declare(strict_types=1);

require __DIR__ . '/../src/bootstrap.php';

$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';

$dummy_hash = $_SESSION['dummy_hash'] ??= password_hash('dummy_password', PASSWORD_DEFAULT);

function render(string $view, array $data = []): void
{
    $data['view'] = $view;
    extract($data);
    require __DIR__ . '/../src/views/layout.php';
}

if ($path === '/' && $method === 'GET') {
    $user = current_user();
    render('home', ['user' => $user]);
    exit;
}

if ($path === '/register' && $method === 'GET') {
    render('register');
    exit;
}

if ($path === '/register' && $method === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        set_flash('error', 'Invalid CSRF token.');
        redirect('/register');
    }

    if (!rate_limit('register:' . $ip, 5, 900)) {
        set_flash('error', 'Too many attempts. Try again later.');
        redirect('/register');
    }

    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm'] ?? '';

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        set_flash('error', 'Email is not valid.');
        redirect('/register');
    }

    if (strlen($password) < 8) {
        set_flash('error', 'Password must be at least 8 characters.');
        redirect('/register');
    }

    if ($password !== $confirm) {
        set_flash('error', 'Password confirmation does not match.');
        redirect('/register');
    }

    $hash = password_hash($password, PASSWORD_DEFAULT);

    try {
        $stmt = db()->prepare('INSERT INTO users (email, password_hash, created_at) VALUES (:email, :hash, NOW())');
        $stmt->execute(['email' => $email, 'hash' => $hash]);
    } catch (PDOException $exception) {
        if ((int) $exception->getCode() === 23000) {
            set_flash('error', 'Email already registered.');
            redirect('/register');
        }

        throw $exception;
    }

    set_flash('success', 'Account created. Please log in.');
    redirect('/login');
}

if ($path === '/login' && $method === 'GET') {
    render('login');
    exit;
}

if ($path === '/login' && $method === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        set_flash('error', 'Invalid CSRF token.');
        redirect('/login');
    }

    if (!rate_limit('login:' . $ip, 5, 900)) {
        set_flash('error', 'Too many attempts. Try again later.');
        redirect('/login');
    }

    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = db()->prepare('SELECT id, email, password_hash FROM users WHERE email = :email');
    $stmt->execute(['email' => $email]);
    $user = $stmt->fetch();

    $hash = $user['password_hash'] ?? $dummy_hash;
    $valid = password_verify($password, $hash);

    if (!$user || !$valid) {
        set_flash('error', 'Invalid credentials.');
        redirect('/login');
    }

    session_regenerate_id(true);
    $_SESSION['user_id'] = $user['id'];

    $stmt = db()->prepare('UPDATE users SET last_login_at = NOW() WHERE id = :id');
    $stmt->execute(['id' => $user['id']]);

    redirect('/');
}

if ($path === '/logout' && $method === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        set_flash('error', 'Invalid CSRF token.');
        redirect('/');
    }

    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
    }
    session_destroy();

    redirect('/login');
}

http_response_code(404);
render('not_found');
