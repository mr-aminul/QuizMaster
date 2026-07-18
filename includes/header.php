<?php

declare(strict_types=1);

$user = current_user();
$pageTitle = $pageTitle ?? APP_NAME;
$bodyClass = $bodyClass ?? '';
$flash = get_flash();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($pageTitle) ?> · <?= e(APP_NAME) ?></title>
  <meta name="description" content="QuizMaster — interactive quizzes for learning, self-assessment, and friendly competition.">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,500;12..96,700;12..96,800&family=Figtree:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= e(url('assets/css/style.css')) ?>">
</head>
<body class="<?= e($bodyClass) ?>">
  <a class="skip-link" href="#main">Skip to content</a>
  <div class="page-shell">
    <header class="site-header">
      <div class="container header-inner">
        <a class="brand" href="<?= e(url('index.php')) ?>" aria-label="<?= e(APP_NAME) ?> home">
          <span class="brand-mark" aria-hidden="true">Q</span>
          <span class="brand-text"><?= e(APP_NAME) ?></span>
        </a>

        <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="site-nav" data-nav-toggle>
          <span class="sr-only">Menu</span>
          <span></span><span></span>
        </button>

        <nav class="site-nav" id="site-nav" data-nav>
          <a href="<?= e(url('index.php')) ?>">Home</a>
          <a href="<?= e(url('quizzes.php')) ?>">Quizzes</a>
          <a href="<?= e(url('leaderboard.php')) ?>">Leaderboard</a>
          <?php if ($user): ?>
            <a href="<?= e(url('profile.php')) ?>">My Scores</a>
            <?php if (is_admin()): ?>
              <a href="<?= e(url('admin/index.php')) ?>">Admin</a>
            <?php endif; ?>
            <a class="nav-user" href="<?= e(url('profile.php')) ?>"><?= e($user['name']) ?></a>
            <a class="btn btn-ghost btn-sm" href="<?= e(url('logout.php')) ?>">Log out</a>
          <?php else: ?>
            <a href="<?= e(url('login.php')) ?>">Log in</a>
            <a class="btn btn-primary btn-sm" href="<?= e(url('register.php')) ?>">Sign up</a>
          <?php endif; ?>
        </nav>
      </div>
    </header>

    <?php if ($flash): ?>
      <div class="container">
        <div class="alert alert-<?= e($flash['type']) ?>" role="status"><?= e($flash['message']) ?></div>
      </div>
    <?php endif; ?>

    <main id="main">
