<?php

declare(strict_types=1);

require_once __DIR__ . '/config/config.php';

if (is_logged_in()) {
    redirect('index.php');
}

$error = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $email = trim((string) ($_POST['email'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');

    if ($email === '' || $password === '') {
        $error = 'Email and password are required.';
    } elseif (attempt_login($email, $password)) {
        flash('success', 'Welcome back!');
        redirect(is_admin() ? 'admin/index.php' : 'quizzes.php');
    } else {
        $error = 'Invalid email or password.';
    }
}

$pageTitle = 'Log in';
$bodyClass = 'page-auth';
require __DIR__ . '/includes/header.php';
?>

<section class="section auth-section">
  <div class="container narrow">
    <div class="auth-panel">
      <h1>Log in</h1>
      <p class="auth-lead">Access your quizzes, scores, and leaderboard ranking.</p>

      <?php if ($error !== ''): ?>
        <div class="alert alert-error" role="alert"><?= e($error) ?></div>
      <?php endif; ?>

      <form method="post" action="<?= e(url('login.php')) ?>" novalidate>
        <?= csrf_field() ?>
        <div class="field">
          <label for="email">Email</label>
          <input type="email" id="email" name="email" value="<?= e($email) ?>" autocomplete="email" required>
        </div>
        <div class="field">
          <label for="password">Password</label>
          <input type="password" id="password" name="password" autocomplete="current-password" required minlength="6">
        </div>
        <button class="btn btn-primary btn-block" type="submit">Log in</button>
      </form>

      <p class="auth-switch">No account yet? <a href="<?= e(url('register.php')) ?>">Sign up</a></p>
      <div class="demo- creds">
        <p><strong>Demo accounts</strong></p>
        <p>Admin: admin@quizmaster.com / admin123</p>
        <p>Student: student@quizmaster.com / student123</p>
      </div>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
