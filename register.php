<?php

declare(strict_types=1);

require_once __DIR__ . '/config/config.php';

if (is_logged_in()) {
    redirect('index.php');
}

$error = '';
$name = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $name = (string) ($_POST['name'] ?? '');
    $email = (string) ($_POST['email'] ?? '');
    $password = (string) ($_POST['password'] ?? '');
    $confirm = (string) ($_POST['password_confirm'] ?? '');

    if ($password !== $confirm) {
        $error = 'Passwords do not match.';
    } else {
        $result = register_user($name, $email, $password);
        if ($result['ok']) {
            flash('success', 'Account created. You are ready to take quizzes!');
            redirect('quizzes.php');
        }
        $error = (string) $result['error'];
    }
}

$pageTitle = 'Sign up';
$bodyClass = 'page-auth';
require __DIR__ . '/includes/header.php';
?>

<section class="section auth-section">
  <div class="container narrow">
    <div class="auth-panel">
      <h1>Create account</h1>
      <p class="auth-lead">Save your scores and compete on the leaderboard.</p>

      <?php if ($error !== ''): ?>
        <div class="alert alert-error" role="alert"><?= e($error) ?></div>
      <?php endif; ?>

      <form method="post" action="<?= e(url('register.php')) ?>" novalidate>
        <?= csrf_field() ?>
        <div class="field">
          <label for="name">Full name</label>
          <input type="text" id="name" name="name" value="<?= e($name) ?>" autocomplete="name" required minlength="2">
        </div>
        <div class="field">
          <label for="email">Email</label>
          <input type="email" id="email" name="email" value="<?= e($email) ?>" autocomplete="email" required>
        </div>
        <div class="field">
          <label for="password">Password</label>
          <input type="password" id="password" name="password" autocomplete="new-password" required minlength="6" aria-describedby="password-help">
          <span class="hint" id="password-help">At least 6 characters.</span>
        </div>
        <div class="field">
          <label for="password_confirm">Confirm password</label>
          <input type="password" id="password_confirm" name="password_confirm" autocomplete="new-password" required minlength="6">
        </div>
        <button class="btn btn-primary btn-block" type="submit">Sign up</button>
      </form>

      <p class="auth-switch">Already registered? <a href="<?= e(url('login.php')) ?>">Log in</a></p>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
