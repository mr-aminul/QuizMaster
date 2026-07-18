<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/config/config.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = (string) ($_POST['action'] ?? '');
    $id = (int) ($_POST['id'] ?? 0);

    if ($action === 'delete' && $id > 0) {
        $stmt = db()->prepare('DELETE FROM quizzes WHERE id = ?');
        $stmt->execute([$id]);
        flash('success', 'Quiz deleted.');
    }

    if ($action === 'toggle' && $id > 0) {
        $stmt = db()->prepare('UPDATE quizzes SET is_published = CASE WHEN is_published = 1 THEN 0 ELSE 1 END WHERE id = ?');
        $stmt->execute([$id]);
        flash('success', 'Quiz visibility updated.');
    }

    redirect('admin/quizzes.php');
}

$quizzes = db()->query(
    'SELECT q.*, c.name AS category_name,
            (SELECT COUNT(*) FROM questions WHERE quiz_id = q.id) AS question_count,
            (SELECT COUNT(*) FROM attempts WHERE quiz_id = q.id) AS attempt_count
     FROM quizzes q
     JOIN categories c ON c.id = q.category_id
     ORDER BY q.updated_at DESC'
)->fetchAll();

$pageTitle = 'Manage Quizzes';
$bodyClass = 'page-admin';
require dirname(__DIR__) . '/includes/header.php';
?>

<section class="section">
  <div class="container">
    <div class="section-head admin-head">
      <div>
        <h1>Manage quizzes</h1>
        <p>Create, edit, publish, and remove quizzes.</p>
      </div>
      <a class="btn btn-primary" href="<?= e(url('admin/quiz-form.php')) ?>">New quiz</a>
    </div>

    <div class="admin-nav">
      <a href="<?= e(url('admin/index.php')) ?>">Overview</a>
      <a class="is-active" href="<?= e(url('admin/quizzes.php')) ?>">Quizzes</a>
      <a href="<?= e(url('admin/users.php')) ?>">Users</a>
    </div>

    <div class="table-wrap">
      <table class="data-table">
        <thead>
          <tr>
            <th>Title</th>
            <th>Category</th>
            <th>Questions</th>
            <th>Attempts</th>
            <th>Time</th>
            <th>Status</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($quizzes as $quiz): ?>
            <tr>
              <td><?= e($quiz['title']) ?></td>
              <td><?= e($quiz['category_name']) ?></td>
              <td><?= (int) $quiz['question_count'] ?></td>
              <td><?= (int) $quiz['attempt_count'] ?></td>
              <td><?= e(format_duration((int) $quiz['time_limit'])) ?></td>
              <td>
                <span class="status-pill <?= (int) $quiz['is_published'] === 1 ? 'is-live' : 'is-draft' ?>">
                  <?= (int) $quiz['is_published'] === 1 ? 'Published' : 'Draft' ?>
                </span>
              </td>
              <td class="actions">
                <a href="<?= e(url('admin/questions.php?quiz_id=' . $quiz['id'])) ?>">Questions</a>
                <a href="<?= e(url('admin/quiz-form.php?id=' . $quiz['id'])) ?>">Edit</a>
                <form method="post" class="inline-form">
                  <?= csrf_field() ?>
                  <input type="hidden" name="id" value="<?= (int) $quiz['id'] ?>">
                  <input type="hidden" name="action" value="toggle">
                  <button type="submit" class="link-btn"><?= (int) $quiz['is_published'] === 1 ? 'Unpublish' : 'Publish' ?></button>
                </form>
                <form method="post" class="inline-form" onsubmit="return confirm('Delete this quiz and all its questions?');">
                  <?= csrf_field() ?>
                  <input type="hidden" name="id" value="<?= (int) $quiz['id'] ?>">
                  <input type="hidden" name="action" value="delete">
                  <button type="submit" class="link-btn danger">Delete</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</section>

<?php require dirname(__DIR__) . '/includes/footer.php'; ?>
