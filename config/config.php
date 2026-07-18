<?php

declare(strict_types=1);

define('APP_NAME', 'QuizMaster');
define('APP_ROOT', dirname(__DIR__));
define('BASE_URL', ''); // e.g. '/QuizMaster' if hosted in a subfolder (XAMPP)
define('APP_SECRET', (string) (getenv('APP_SECRET') ?: 'quizmaster-local-dev-secret'));

date_default_timezone_set('UTC');

// Serverless-friendly session storage
if (getenv('VERCEL') || getenv('AWS_LAMBDA_FUNCTION_NAME')) {
    $sessionPath = '/tmp/quizmaster-sessions';
    if (!is_dir($sessionPath)) {
        @mkdir($sessionPath, 0700, true);
    }
    session_save_path($sessionPath);
}

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 60 * 60 * 24 * 14,
        'path' => '/',
        'secure' => (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
            || (isset($_SERVER['SERVER_PORT']) && (int) $_SERVER['SERVER_PORT'] === 443)
            || (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https'),
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

require_once APP_ROOT . '/config/database.php';
require_once APP_ROOT . '/includes/functions.php';
require_once APP_ROOT . '/includes/auth.php';

restore_auth_from_cookie();
