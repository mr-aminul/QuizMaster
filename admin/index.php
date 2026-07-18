<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/config/config.php';
require_admin();

$counts = [
    'users' => (int) db()->query('SELECT COUNT(*) FROM users')->fetchColumn(),
    'quizzes' => (int) db()->query('SELECT COUNT(*) FROM quizzes')->fetchColumn(),
    'questions' => (int) db()->query('SELECT COUNT(*) FROM questions')->fetchColumn(),
    'attempts' => (int) db()->query('SELECT COUNT(*) FROM attempts')->fetchColumn(),
];

$recent = db()->query(
    'SELECT a.percentage, a.completed_at, u.name AS user_name, q.title AS quiz_title
     FROM attempts a
     JOIN users u ON u.id = a.user_id
     JOIN quizzes q ON q.id = a.quiz_id
     ORDER BY a.completed_at DESC
     LIMIT 8'
)->fetchAll();

$pageTitle = 'Admin Dashboard';
$bodyClass = 'page-admin';
require dirname(__DIR__) . '/includes/header.php';
?>

<section class="section">
  <div class="container">
    <div class="section-head admin-head">
      <div>
        <h1>Admin dashboard</h1>
        <p>Create quizzes, manage questions, and monitor activity.</p>
      </div>
      <a class="btn btn-primary" href="<?= e(url('admin/quiz-form.php')) ?>">New quiz</a>
    </div>

    <div class="admin-nav">
      <a class="is-active" href="<?= e(url('admin/index.php')) ?>">Overview</a>
      <a href="<?= e(url('admin/quizzes.php')) ?>">Quizzes</a>
      <a href="<?= e(url('admin/users.php')) ?>">Users</a>
    </div>

    <ul class="result-stats profile-stats">
      <li><strong><?= $counts['users'] ?></strong><span>Users</span></li>
      <li><strong><?= $counts['quizzes'] ?></strong><span>Quizzes</span></li>
      <li><strong><?= $counts['questions'] ?></strong><span>Questions</span></li>
      <li><strong><?= $counts['attempts'] ?></strong><span>Attempts</span></li>
    </ul>

    <h2 class="subhead">Recent attempts</h2>
    <?php if ($recent === []): ?>
      <p class="muted">No attempts yet.</p>
    <?php else: ?>
      <div class="table-wrap">
        <table class="data-table">
          <thead>
            <tr>
              <th>User</th>
              <th>Quiz</th>
              <th>Score</th>
              <th>When</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($recent as $row): ?>
              <tr>
                <td><?= e($row['user_name']) ?></td>
                <td><?= e($row['quiz_title']) ?></td>
                <td><?= e(number_format((float) $row['percentage'], 0)) ?>%</td>
                <td><?= e(date('M j, Y g:i A', strtotime($row['completed_at']))) ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>
</section>

<?php require dirname(__DIR__) . '/includes/footer.php'; ?>
