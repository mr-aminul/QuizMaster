<?php

declare(strict_types=1);

require_once __DIR__ . '/config/config.php';

$pageTitle = 'Home';
$bodyClass = 'page-home';
$categories = get_categories();
$featured = array_slice(get_published_quizzes(), 0, 4);
$totalQuizzes = count(get_published_quizzes());

require __DIR__ . '/includes/header.php';
?>

<section class="hero">
  <div class="hero-atmosphere" aria-hidden="true"></div>
  <div class="container hero-grid">
    <div class="hero-copy">
      <p class="brand-lockup"><?= e(APP_NAME) ?></p>
      <h1>Test your knowledge. Beat the clock.</h1>
      <p class="hero-lead">Timed multiple-choice quizzes across education, general knowledge, technology, and entertainment — with instant scores.</p>
      <div class="hero-actions">
        <a class="btn btn-primary btn-lg" href="<?= e(url('quizzes.php')) ?>">Start a quiz</a>
        <?php if (!is_logged_in()): ?>
          <a class="btn btn-secondary btn-lg" href="<?= e(url('register.php')) ?>">Create free account</a>
        <?php else: ?>
          <a class="btn btn-secondary btn-lg" href="<?= e(url('leaderboard.php')) ?>">View leaderboard</a>
        <?php endif; ?>
      </div>
    </div>
    <div class="hero-visual" aria-hidden="true">
      <div class="score-orb">
        <span class="score-orb-label">Live score</span>
        <span class="score-orb-value" data-count-up="98">0</span>
        <span class="score-orb-unit">%</span>
      </div>
      <div class="timer-chip">
        <span class="timer-dot"></span>
        <span>04:32 remaining</span>
      </div>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section-head">
      <h2>Topics to explore</h2>
      <p>Pick a category and challenge yourself with curated quizzes.</p>
    </div>
    <div class="category-grid">
      <?php foreach ($categories as $category): ?>
        <a class="category-tile" href="<?= e(url('quizzes.php?category=' . $category['slug'])) ?>">
          <span class="category-icon"><?= category_icon($category['icon']) ?></span>
          <span class="category-name"><?= e($category['name']) ?></span>
          <span class="category-desc"><?= e($category['description']) ?></span>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section section-muted">
  <div class="container">
    <div class="section-head">
      <h2>Featured quizzes</h2>
      <p><?= (int) $totalQuizzes ?> published quizzes ready when you are.</p>
    </div>
    <div class="quiz-grid">
      <?php foreach ($featured as $quiz): ?>
        <article class="quiz-card">
          <p class="quiz-meta">
            <span><?= e($quiz['category_name']) ?></span>
            <span><?= (int) $quiz['question_count'] ?> questions</span>
            <span><?= format_duration((int) $quiz['time_limit']) ?></span>
          </p>
          <h3><?= e($quiz['title']) ?></h3>
          <p><?= e($quiz['description']) ?></p>
          <a class="btn btn-primary" href="<?= e(url('quiz.php?id=' . $quiz['id'])) ?>">Take quiz</a>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section">
  <div class="container benefits">
    <div class="section-head">
      <h2>Why <?= e(APP_NAME) ?>?</h2>
      <p>Built for learning efficiency, instant feedback, and healthy competition.</p>
    </div>
    <ul class="benefit-list">
      <li>
        <strong>Instant results</strong>
        <span>Automated scoring shows your percentage the moment you finish.</span>
      </li>
      <li>
        <strong>Timed challenges</strong>
        <span>Built-in timers keep sessions focused and exam-ready.</span>
      </li>
      <li>
        <strong>Track progress</strong>
        <span>Review your attempt history and climb the leaderboard.</span>
      </li>
      <li>
        <strong>Admin control</strong>
        <span>Instructors can create, edit, and publish quizzes with ease.</span>
      </li>
    </ul>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
