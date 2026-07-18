<?php

declare(strict_types=1);

function current_user(): ?array
{
    if (empty($_SESSION['user_id'])) {
        return null;
    }

    static $user = null;
    static $loaded = false;

    if ($loaded) {
        return $user;
    }

    $loaded = true;
    $stmt = db()->prepare('SELECT id, name, email, role, created_at FROM users WHERE id = ?');
    $stmt->execute([(int) $_SESSION['user_id']]);
    $user = $stmt->fetch() ?: null;

    if ($user === null) {
        unset($_SESSION['user_id']);
        clear_auth_cookie();
    }

    return $user;
}

function is_logged_in(): bool
{
    return current_user() !== null;
}

function is_admin(): bool
{
    $user = current_user();
    return $user !== null && $user['role'] === 'admin';
}

function require_login(): void
{
    if (!is_logged_in()) {
        flash('error', 'Please log in to continue.');
        redirect('login.php');
    }
}

function require_admin(): void
{
    require_login();
    if (!is_admin()) {
        flash('error', 'Admin access required.');
        redirect('index.php');
    }
}

function set_auth_cookie(int $userId): void
{
    $expires = time() + (60 * 60 * 24 * 14);
    $payload = $userId . '.' . $expires;
    $signature = hash_hmac('sha256', $payload, APP_SECRET);
    $secure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https');

    setcookie('qm_auth', $payload . '.' . $signature, [
        'expires' => $expires,
        'path' => '/',
        'secure' => $secure,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
}

function clear_auth_cookie(): void
{
    if (isset($_COOKIE['qm_auth'])) {
        setcookie('qm_auth', '', [
            'expires' => time() - 3600,
            'path' => '/',
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
    }
}

function restore_auth_from_cookie(): void
{
    if (!empty($_SESSION['user_id'])) {
        return;
    }

    $raw = $_COOKIE['qm_auth'] ?? '';
    if (!is_string($raw) || $raw === '') {
        return;
    }

    $parts = explode('.', $raw);
    if (count($parts) !== 3) {
        return;
    }

    [$userId, $expires, $signature] = $parts;
    $payload = $userId . '.' . $expires;
    $expected = hash_hmac('sha256', $payload, APP_SECRET);

    if (!hash_equals($expected, $signature)) {
        clear_auth_cookie();
        return;
    }

    if ((int) $expires < time()) {
        clear_auth_cookie();
        return;
    }

    $_SESSION['user_id'] = (int) $userId;
}

function attempt_login(string $email, string $password): bool
{
    $stmt = db()->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
    $stmt->execute([strtolower(trim($email))]);
    $user = $stmt->fetch();

    if (!$user || !password_verify($password, $user['password'])) {
        return false;
    }

    session_regenerate_id(true);
    $_SESSION['user_id'] = (int) $user['id'];
    set_auth_cookie((int) $user['id']);
    return true;
}

function register_user(string $name, string $email, string $password): array
{
    $name = trim($name);
    $email = strtolower(trim($email));

    if ($name === '' || strlen($name) < 2) {
        return ['ok' => false, 'error' => 'Please enter your full name (at least 2 characters).'];
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return ['ok' => false, 'error' => 'Please enter a valid email address.'];
    }

    if (strlen($password) < 6) {
        return ['ok' => false, 'error' => 'Password must be at least 6 characters.'];
    }

    $check = db()->prepare('SELECT id FROM users WHERE email = ?');
    $check->execute([$email]);
    if ($check->fetch()) {
        return ['ok' => false, 'error' => 'An account with this email already exists.'];
    }

    $stmt = db()->prepare(
        'INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)'
    );
    $stmt->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT), 'user']);

    session_regenerate_id(true);
    $userId = (int) db()->lastInsertId();
    $_SESSION['user_id'] = $userId;
    set_auth_cookie($userId);

    return ['ok' => true, 'error' => null];
}

function logout_user(): void
{
    $_SESSION = [];
    clear_auth_cookie();
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'] ?? '', (bool) $params['secure'], (bool) $params['httponly']);
    }
    session_destroy();
}
