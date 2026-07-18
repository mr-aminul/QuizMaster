<?php

declare(strict_types=1);

require_once __DIR__ . '/config/config.php';

$quizId = isset($_GET['quiz']) ? (int) $_GET['quiz'] : null;
$quizzes = get_published_quizzes();
$entries = get_leaderboard(20, $quizId > 0 ? $quizId : null);

$pageTitle = 'Leaderboard';
$bodyClass = 'page-leaderboard';

require __DIR__ . '/includes/header.php';
?>

<section class="section">
  <div class="container">
    <div class="section-head">
      <h1>Leaderboard</h1>
      <p>Top scores across QuizMaster — compete and improve.</p>
    </div>

    <form class="filter-bar filter-form" method="get" action="<?= e(url('leaderboard.php')) ?>">
      <label class="sr-only" for="quiz">Filter by quiz</label>
      <select id="quiz" name="quiz" onchange="this.form.submit()">
        <option value="">All quizzes</option>
        <?php foreach ($quizzes as $quiz): ?>
          <option value="<?= (int) $quiz['id'] ?>" <?= $quizId === (int) $quiz['id'] ? 'selected' : '' ?>>
            <?= e($quiz['title']) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </form>

    <?php if ($entries === []): ?>
      <div class="empty-state">
        <h2>No scores yet</h2>
        <p>Be the first to complete a quiz and claim the top spot.</p>
        <a class="btn btn-primary" href="<?= e(url('quizzes.php')) ?>">Browse quizzes</a>
      </div>
    <?php else: ?>
      <div class="table-wrap">
        <table class="data-table">
          <thead>
            <tr>
              <th scope="col">Rank</th>
              <th scope="col">Player</th>
              <th scope="col">Quiz</th>
              <th scope="col">Score</th>
              <th scope="col">Time</th>
              <th scope="col">Date</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($entries as $index => $entry): ?>
              <tr>
                <td><span class="rank">#<?= $index + 1 ?></span></td>
                <td><?= e($entry['user_name']) ?></td>
                <td><?= e($entry['quiz_title']) ?></td>
                <td><?= e(number_format((float) $entry['percentage'], 0)) ?>% (<?= (int) $entry['score'] ?>/<?= (int) $entry['max_score'] ?>)</td>
                <td><?= e(format_duration((int) $entry['time_taken'])) ?></td>
                <td><?= e(date('M j, Y', strtotime($entry['completed_at']))) ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
