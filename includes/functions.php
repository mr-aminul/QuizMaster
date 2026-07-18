<?php

declare(strict_types=1);

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function url(string $path = ''): string
{
    $path = ltrim($path, '/');
    $base = rtrim(BASE_URL, '/');

    if ($path === '') {
        return $base === '' ? '/' : $base . '/';
    }

    return ($base === '' ? '' : $base) . '/' . $path;
}

function redirect(string $path): never
{
    header('Location: ' . url($path));
    exit;
}

function flash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function get_flash(): ?array
{
    if (!isset($_SESSION['flash'])) {
        return null;
    }

    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $flash;
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function verify_csrf(): void
{
    $token = $_POST['csrf_token'] ?? '';
    if (!is_string($token) || !hash_equals(csrf_token(), $token)) {
        http_response_code(403);
        exit('Invalid security token. Please go back and try again.');
    }
}

function format_duration(int $seconds): string
{
    $seconds = max(0, $seconds);
    $minutes = intdiv($seconds, 60);
    $remain = $seconds % 60;

    if ($minutes === 0) {
        return $remain . 's';
    }

    return $minutes . 'm ' . str_pad((string) $remain, 2, '0', STR_PAD_LEFT) . 's';
}

function score_label(float $percentage): string
{
    if ($percentage >= 90) {
        return 'Excellent';
    }
    if ($percentage >= 75) {
        return 'Great';
    }
    if ($percentage >= 50) {
        return 'Good';
    }
    return 'Keep practicing';
}

function category_icon(string $icon): string
{
    return match ($icon) {
        'graduation' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3 1 9l11 6 9-4.91V17h2V9L12 3zm0 13.09L4.24 12 12 7.91 19.76 12 12 16.09zM5 14.5v3.25C5 20.54 8.13 22 12 22s7-1.46 7-4.25V14.5l-7 3.82L5 14.5z"/></svg>',
        'globe' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20zm7.93 9h-3.17a15.4 15.4 0 0 0-1.2-5.06A8.03 8.03 0 0 1 19.93 11zM12 4c.9 0 2.3 1.84 3.03 5H8.97C9.7 5.84 11.1 4 12 4zM4.07 13h3.17c.24 1.83.74 3.53 1.2 5.06A8.03 8.03 0 0 1 4.07 13zm3.17-2H4.07a8.03 8.03 0 0 1 4.37-5.06A15.4 15.4 0 0 0 7.24 11zM12 20c-.9 0-2.3-1.84-3.03-5h6.06C14.3 18.16 12.9 20 12 20zm2.56-2.06c.46-1.53.96-3.23 1.2-5.06h3.17a8.03 8.03 0 0 1-4.37 5.06z"/></svg>',
        'chip' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 3v2H7a2 2 0 0 0-2 2v2H3v2h2v2H3v2h2v2a2 2 0 0 0 2 2h2v2h2v-2h2v2h2v-2h2a2 2 0 0 0 2-2v-2h2v-2h-2v-2h2V9h-2V7a2 2 0 0 0-2-2h-2V3h-2v2h-2V3H9zm0 4h6v10H9V7zm2 2v6h2V9h-2z"/></svg>',
        'film' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M18 4H6a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2zM8 6h2v2H8V6zm0 4h2v2H8v-2zm0 4h2v2H8v-2zm8 4h-2v-2h2v2zm0-4h-2v-2h2v2zm0-4h-2V6h2v2zM4 8h2v2H4V8zm0 4h2v2H4v-2zm16-4h-2v2h2V8zm0 4h-2v2h2v-2z"/></svg>',
        default => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 6h16v2H4V6zm0 5h16v2H4v-2zm0 5h10v2H4v-2z"/></svg>',
    };
}

function get_categories(): array
{
    return db()->query('SELECT * FROM categories ORDER BY name')->fetchAll();
}

function get_published_quizzes(?int $categoryId = null): array
{
    $sql = 'SELECT q.*, c.name AS category_name, c.slug AS category_slug, c.icon AS category_icon,
                   (SELECT COUNT(*) FROM questions WHERE quiz_id = q.id) AS question_count
            FROM quizzes q
            JOIN categories c ON c.id = q.category_id
            WHERE q.is_published = 1';
    $params = [];

    if ($categoryId !== null) {
        $sql .= ' AND q.category_id = ?';
        $params[] = $categoryId;
    }

    $sql .= ' ORDER BY c.name, q.title';
    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

function get_quiz(int $id, bool $publishedOnly = true): ?array
{
    $sql = 'SELECT q.*, c.name AS category_name, c.slug AS category_slug
            FROM quizzes q
            JOIN categories c ON c.id = q.category_id
            WHERE q.id = ?';
    if ($publishedOnly) {
        $sql .= ' AND q.is_published = 1';
    }

    $stmt = db()->prepare($sql);
    $stmt->execute([$id]);
    $quiz = $stmt->fetch();
    return $quiz ?: null;
}

function get_quiz_questions(int $quizId): array
{
    $stmt = db()->prepare(
        'SELECT * FROM questions WHERE quiz_id = ? ORDER BY sort_order, id'
    );
    $stmt->execute([$quizId]);
    $questions = $stmt->fetchAll();

    if ($questions === []) {
        return [];
    }

    $ids = array_column($questions, 'id');
    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    $optStmt = db()->prepare(
        "SELECT * FROM options WHERE question_id IN ($placeholders) ORDER BY sort_order, id"
    );
    $optStmt->execute($ids);
    $options = $optStmt->fetchAll();

    $grouped = [];
    foreach ($options as $option) {
        $grouped[(int) $option['question_id']][] = $option;
    }

    foreach ($questions as &$question) {
        $question['options'] = $grouped[(int) $question['id']] ?? [];
    }
    unset($question);

    return $questions;
}

function get_leaderboard(int $limit = 10, ?int $quizId = null): array
{
    $sql = 'SELECT a.percentage, a.score, a.max_score, a.time_taken, a.completed_at,
                   u.name AS user_name, q.title AS quiz_title
            FROM attempts a
            JOIN users u ON u.id = a.user_id
            JOIN quizzes q ON q.id = a.quiz_id';
    $params = [];

    if ($quizId !== null) {
        $sql .= ' WHERE a.quiz_id = ?';
        $params[] = $quizId;
    }

    $sql .= ' ORDER BY a.percentage DESC, a.time_taken ASC, a.completed_at ASC LIMIT ?';
    $params[] = $limit;

    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}
