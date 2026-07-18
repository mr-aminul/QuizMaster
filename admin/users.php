<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/config/config.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $userId = (int) ($_POST['user_id'] ?? 0);
    $role = (string) ($_POST['role'] ?? 'user');
    $currentId = (int) current_user()['id'];

    if ($userId > 0 && $userId !== $currentId && in_array($role, ['user', 'admin'], true)) {
        $stmt = db()->prepare('UPDATE users SET role = ? WHERE id = ?');
        $stmt->execute([$role, $userId]);
        flash('success', 'User role updated.');
    } else {
        flash('error', 'Unable to update that user.');
    }

    redirect('admin/users.php');
}

$users = db()->query(
    'SELECT u.*,
            (SELECT COUNT(*) FROM attempts a WHERE a.user_id = u.id) AS attempt_count
     FROM users u
     ORDER BY u.created_at DESC'
)->fetchAll();

$pageTitle = 'Manage Users';
$bodyClass = 'page-admin';
require dirname(__DIR__) . '/includes/header.php';
?>

<section class="section">
  <div class="container">
    <div class="section-head">
      <h1>Users</h1>
      <p>View accounts and assign admin access.</p>
    </div>

    <div class="admin-nav">
      <a href="<?= e(url('admin/index.php')) ?>">Overview</a>
      <a href="<?= e(url('admin/quizzes.php')) ?>">Quizzes</a>
      <a class="is-active" href="<?= e(url('admin/users.php')) ?>">Users</a>
    </div>

    <div class="table-wrap">
      <table class="data-table">
        <thead>
          <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Role</th>
            <th>Attempts</th>
            <th>Joined</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($users as $row): ?>
            <tr>
              <td><?= e($row['name']) ?></td>
              <td><?= e($row['email']) ?></td>
              <td><span class="status-pill <?= $row['role'] === 'admin' ? 'is-live' : 'is-draft' ?>"><?= e($row['role']) ?></span></td>
              <td><?= (int) $row['attempt_count'] ?></td>
              <td><?= e(date('M j, Y', strtotime($row['created_at']))) ?></td>
              <td>
                <?php if ((int) $row['id'] === (int) current_user()['id']): ?>
                  <span class="muted">You</span>
                <?php else: ?>
                  <form method="post" class="inline-form">
                    <?= csrf_field() ?>
                    <input type="hidden" name="user_id" value="<?= (int) $row['id'] ?>">
                    <input type="hidden" name="role" value="<?= $row['role'] === 'admin' ? 'user' : 'admin' ?>">
                    <button type="submit" class="link-btn">
                      <?= $row['role'] === 'admin' ? 'Make user' : 'Make admin' ?>
                    </button>
                  </form>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</section>

<?php require dirname(__DIR__) . '/includes/footer.php'; ?>
