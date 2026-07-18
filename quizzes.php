<?php

declare(strict_types=1);

require_once __DIR__ . '/config/config.php';

$categories = get_categories();
$slug = trim((string) ($_GET['category'] ?? ''));
$selectedCategory = null;
$categoryId = null;

if ($slug !== '') {
    foreach ($categories as $category) {
        if ($category['slug'] === $slug) {
            $selectedCategory = $category;
            $categoryId = (int) $category['id'];
            break;
        }
    }
}

$quizzes = get_published_quizzes($categoryId);
$pageTitle = $selectedCategory ? $selectedCategory['name'] . ' Quizzes' : 'All Quizzes';
$bodyClass = 'page-quizzes';

require __DIR__ . '/includes/header.php';
?>

<section class="section">
  <div class="container">
    <div class="section-head">
      <h1><?= e($pageTitle) ?></h1>
      <p>Choose a quiz, answer under the timer, and see your score instantly.</p>
    </div>

    <div class="filter-bar" role="navigation" aria-label="Quiz categories">
      <a class="filter-chip<?= $selectedCategory === null ? ' is-active' : '' ?>" href="<?= e(url('quizzes.php')) ?>">All</a>
      <?php foreach ($categories as $category): ?>
        <a class="filter-chip<?= ($selectedCategory && $selectedCategory['id'] === $category['id']) ? ' is-active' : '' ?>"
           href="<?= e(url('quizzes.php?category=' . $category['slug'])) ?>">
          <?= e($category['name']) ?>
        </a>
      <?php endforeach; ?>
    </div>

    <?php if ($quizzes === []): ?>
      <div class="empty-state">
        <h2>No quizzes found</h2>
        <p>Check back soon or browse another category.</p>
      </div>
    <?php else: ?>
      <div class="quiz-grid">
        <?php foreach ($quizzes as $quiz): ?>
          <article class="quiz-card">
            <p class="quiz-meta">
              <span><?= e($quiz['category_name']) ?></span>
              <span><?= (int) $quiz['question_count'] ?> questions</span>
              <span><?= format_duration((int) $quiz['time_limit']) ?></span>
            </p>
            <h2><?= e($quiz['title']) ?></h2>
            <p><?= e($quiz['description']) ?></p>
            <a class="btn btn-primary" href="<?= e(url('quiz.php?id=' . $quiz['id'])) ?>">
              <?= is_logged_in() ? 'Start quiz' : 'Log in to start' ?>
            </a>
          </article>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
