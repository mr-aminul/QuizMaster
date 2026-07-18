<?php

declare(strict_types=1);

require_once __DIR__ . '/config/config.php';

require_login();

$user = current_user();
$stmt = db()->prepare(
    'SELECT a.*, q.title AS quiz_title, c.name AS category_name
     FROM attempts a
     JOIN quizzes q ON q.id = a.quiz_id
     JOIN categories c ON c.id = q.category_id
     WHERE a.user_id = ?
     ORDER BY a.completed_at DESC
     LIMIT 50'
);
$stmt->execute([(int) $user['id']]);
$attempts = $stmt->fetchAll();

$statsStmt = db()->prepare(
    'SELECT COUNT(*) AS total_attempts,
            COALESCE(AVG(percentage), 0) AS avg_percentage,
            COALESCE(MAX(percentage), 0) AS best_percentage
     FROM attempts WHERE user_id = ?'
);
$statsStmt->execute([(int) $user['id']]);
$stats = $statsStmt->fetch();

$pageTitle = 'My Scores';
$bodyClass = 'page-profile';

require __DIR__ . '/includes/header.php';
?>

<section class="section">
  <div class="container">
    <div class="section-head">
      <h1><?= e($user['name']) ?></h1>
      <p><?= e($user['email']) ?> · Member since <?= e(date('M Y', strtotime($user['created_at']))) ?></p>
    </div>

    <ul class="result-stats profile-stats">
      <li><strong><?= (int) $stats['total_attempts'] ?></strong><span>Attempts</span></li>
      <li><strong><?= e(number_format((float) $stats['avg_percentage'], 0)) ?>%</strong><span>Average</span></li>
      <li><strong><?= e(number_format((float) $stats['best_percentage'], 0)) ?>%</strong><span>Best</span></li>
    </ul>

    <h2 class="subhead">Recent attempts</h2>
    <?php if ($attempts === []): ?>
      <div class="empty-state">
        <p>You have not taken any quizzes yet.</p>
        <a class="btn btn-primary" href="<?= e(url('quizzes.php')) ?>">Browse quizzes</a>
      </div>
    <?php else: ?>
      <div class="table-wrap">
        <table class="data-table">
          <thead>
            <tr>
              <th scope="col">Quiz</th>
              <th scope="col">Category</th>
              <th scope="col">Score</th>
              <th scope="col">Time</th>
              <th scope="col">Completed</th>
              <th scope="col"></th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($attempts as $attempt): ?>
              <tr>
                <td><?= e($attempt['quiz_title']) ?></td>
                <td><?= e($attempt['category_name']) ?></td>
                <td><?= e(number_format((float) $attempt['percentage'], 0)) ?>%</td>
                <td><?= e(format_duration((int) $attempt['time_taken'])) ?></td>
                <td><?= e(date('M j, Y g:i A', strtotime($attempt['completed_at']))) ?></td>
                <td><a href="<?= e(url('result.php?attempt=' . $attempt['id'])) ?>">View</a></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
