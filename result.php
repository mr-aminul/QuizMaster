<?php

declare(strict_types=1);

require_once __DIR__ . '/config/config.php';

require_login();

$attemptId = (int) ($_GET['attempt'] ?? 0);
$stmt = db()->prepare(
    'SELECT a.*, q.title AS quiz_title, q.id AS quiz_id, c.name AS category_name
     FROM attempts a
     JOIN quizzes q ON q.id = a.quiz_id
     JOIN categories c ON c.id = q.category_id
     WHERE a.id = ? AND a.user_id = ?'
);
$stmt->execute([$attemptId, (int) current_user()['id']]);
$attempt = $stmt->fetch();

if (!$attempt) {
    flash('error', 'Result not found.');
    redirect('profile.php');
}

$detailStmt = db()->prepare(
    'SELECT aa.is_correct, q.question_text, q.points,
            selected.option_text AS selected_text,
            correct.option_text AS correct_text
     FROM attempt_answers aa
     JOIN questions q ON q.id = aa.question_id
     LEFT JOIN options selected ON selected.id = aa.option_id
     LEFT JOIN options correct ON correct.question_id = q.id AND correct.is_correct = 1
     WHERE aa.attempt_id = ?
     ORDER BY q.sort_order, q.id'
);
$detailStmt->execute([$attemptId]);
$details = $detailStmt->fetchAll();

$pageTitle = 'Quiz Result';
$bodyClass = 'page-result';
$percentage = (float) $attempt['percentage'];

require __DIR__ . '/includes/header.php';
?>

<section class="section">
  <div class="container narrow-lg">
    <div class="result-hero">
      <p class="eyebrow"><?= e($attempt['category_name']) ?></p>
      <h1><?= e($attempt['quiz_title']) ?></h1>
      <div class="result-score" data-reveal>
        <span class="result-percent"><?= e(number_format($percentage, 0)) ?>%</span>
        <span class="result-label"><?= e(score_label($percentage)) ?></span>
      </div>
      <ul class="result-stats">
        <li><strong><?= (int) $attempt['score'] ?></strong><span>Score</span></li>
        <li><strong><?= (int) $attempt['max_score'] ?></strong><span>Max</span></li>
        <li><strong><?= e(format_duration((int) $attempt['time_taken'])) ?></strong><span>Time</span></li>
      </ul>
      <div class="hero-actions">
        <a class="btn btn-primary" href="<?= e(url('quiz.php?id=' . $attempt['quiz_id'])) ?>">Retake quiz</a>
        <a class="btn btn-secondary" href="<?= e(url('leaderboard.php')) ?>">Leaderboard</a>
        <a class="btn btn-ghost" href="<?= e(url('quizzes.php')) ?>">More quizzes</a>
      </div>
    </div>

    <div class="review-panel">
      <h2>Answer review</h2>
      <ol class="review-list">
        <?php foreach ($details as $index => $row): ?>
          <li class="review-item <?= (int) $row['is_correct'] === 1 ? 'is-correct' : 'is-wrong' ?>">
            <p class="review-q"><span>Q<?= $index + 1 ?></span> <?= e($row['question_text']) ?></p>
            <p>Your answer: <strong><?= e($row['selected_text'] ?? 'No answer') ?></strong></p>
            <?php if ((int) $row['is_correct'] !== 1): ?>
              <p>Correct answer: <strong><?= e($row['correct_text'] ?? '—') ?></strong></p>
            <?php else: ?>
              <p class="ok-text">Correct (+<?= (int) $row['points'] ?> pt)</p>
            <?php endif; ?>
          </li>
        <?php endforeach; ?>
      </ol>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
