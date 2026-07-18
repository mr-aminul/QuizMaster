<?php

declare(strict_types=1);

/**
 * Vercel PHP front controller.
 * Routes requests to the matching PHP page while keeping the local XAMPP layout intact.
 */

$uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$uri = rawurldecode($uri);

// Normalize
if ($uri !== '/' && str_ends_with($uri, '/')) {
    $uri = rtrim($uri, '/') ?: '/';
}

$root = dirname(__DIR__);

// Let Vercel serve real static files if present; otherwise map to PHP pages.
$staticFile = $root . $uri;
if ($uri !== '/' && is_file($staticFile) && !str_ends_with(strtolower($uri), '.php')) {
    return false;
}

$map = [
    '/' => 'index.php',
    '/index' => 'index.php',
    '/index.php' => 'index.php',
    '/login' => 'login.php',
    '/login.php' => 'login.php',
    '/register' => 'register.php',
    '/register.php' => 'register.php',
    '/logout' => 'logout.php',
    '/logout.php' => 'logout.php',
    '/quizzes' => 'quizzes.php',
    '/quizzes.php' => 'quizzes.php',
    '/quiz' => 'quiz.php',
    '/quiz.php' => 'quiz.php',
    '/result' => 'result.php',
    '/result.php' => 'result.php',
    '/leaderboard' => 'leaderboard.php',
    '/leaderboard.php' => 'leaderboard.php',
    '/profile' => 'profile.php',
    '/profile.php' => 'profile.php',
    '/admin' => 'admin/index.php',
    '/admin/' => 'admin/index.php',
    '/admin/index.php' => 'admin/index.php',
    '/admin/quizzes.php' => 'admin/quizzes.php',
    '/admin/quiz-form.php' => 'admin/quiz-form.php',
    '/admin/questions.php' => 'admin/questions.php',
    '/admin/users.php' => 'admin/users.php',
];

$script = $map[$uri] ?? null;

if ($script === null && str_starts_with($uri, '/admin/')) {
    $candidate = ltrim($uri, '/');
    if (is_file($root . '/' . $candidate)) {
        $script = $candidate;
    }
}

if ($script === null && str_ends_with($uri, '.php')) {
    $candidate = ltrim($uri, '/');
    if (is_file($root . '/' . $candidate)) {
        $script = $candidate;
    }
}

if ($script === null) {
    http_response_code(404);
    header('Content-Type: text/plain; charset=UTF-8');
    echo "404 Not Found\n";
    exit;
}

require $root . '/' . $script;
