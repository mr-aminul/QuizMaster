<?php

declare(strict_types=1);

require_once __DIR__ . '/config/config.php';

require_login();

$quizId = (int) ($_GET['id'] ?? 0);
$quiz = get_quiz($quizId);

if ($quiz === null) {
    flash('error', 'Quiz not found or unavailable.');
    redirect('quizzes.php');
}

$questions = get_quiz_questions($quizId);

if ($questions === []) {
    flash('error', 'This quiz has no questions yet.');
    redirect('quizzes.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $startedAt = (string) ($_POST['started_at'] ?? '');
    $clientElapsed = (int) ($_POST['elapsed_seconds'] ?? 0);
    $startedTs = strtotime($startedAt);
    $now = time();

    if ($startedTs === false) {
        $startedTs = $now - max(0, $clientElapsed);
    }

    $serverElapsed = max(0, $now - $startedTs);
    $timeTaken = $clientElapsed > 0 ? $clientElapsed : $serverElapsed;
    $timeTaken = max(0, min($timeTaken, (int) $quiz['time_limit'] + 5));

    $score = 0;
    $maxScore = 0;
    $answerRows = [];

    foreach ($questions as $question) {
        $qid = (int) $question['id'];
        $points = (int) $question['points'];
        $maxScore += $points;
        $selected = isset($_POST['q'][$qid]) ? (int) $_POST['q'][$qid] : 0;
        $isCorrect = 0;

        foreach ($question['options'] as $option) {
            if ((int) $option['id'] === $selected && (int) $option['is_correct'] === 1) {
                $isCorrect = 1;
                $score += $points;
                break;
            }
        }

        $answerRows[] = [
            'question_id' => $qid,
            'option_id' => $selected > 0 ? $selected : null,
            'is_correct' => $isCorrect,
        ];
    }

    $percentage = $maxScore > 0 ? round(($score / $maxScore) * 100, 2) : 0.0;

    $pdo = db();
    $pdo->beginTransaction();
    try {
        $stmt = $pdo->prepare(
            'INSERT INTO attempts (user_id, quiz_id, score, max_score, percentage, time_taken, started_at, completed_at)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            (int) current_user()['id'],
            $quizId,
            $score,
            $maxScore,
            $percentage,
            $timeTaken,
            date('Y-m-d H:i:s', $startedTs),
            date('Y-m-d H:i:s'),
        ]);
        $attemptId = (int) $pdo->lastInsertId();

        $answerStmt = $pdo->prepare(
            'INSERT INTO attempt_answers (attempt_id, question_id, option_id, is_correct)
             VALUES (?, ?, ?, ?)'
        );
        foreach ($answerRows as $row) {
            $answerStmt->execute([
                $attemptId,
                $row['question_id'],
                $row['option_id'],
                $row['is_correct'],
            ]);
        }

        $pdo->commit();
    } catch (Throwable $e) {
        $pdo->rollBack();
        flash('error', 'Could not save your attempt. Please try again.');
        redirect('quiz.php?id=' . $quizId);
    }

    redirect('result.php?attempt=' . $attemptId);
}

$startedAt = date('c');
$pageTitle = $quiz['title'];
$bodyClass = 'page-quiz';
$extraScripts = ['assets/js/quiz.js'];

require __DIR__ . '/includes/header.php';
?>

<section class="section quiz-take">
  <div class="container narrow-lg">
    <div class="quiz-toolbar">
      <div>
        <p class="eyebrow"><?= e($quiz['category_name']) ?></p>
        <h1><?= e($quiz['title']) ?></h1>
      </div>
      <div class="timer-panel" data-quiz-timer data-limit="<?= (int) $quiz['time_limit'] ?>" aria-live="polite">
        <span class="timer-label">Time left</span>
        <span class="timer-display" data-timer-display><?= format_duration((int) $quiz['time_limit']) ?></span>
      </div>
    </div>

    <p class="quiz-intro"><?= e($quiz['description']) ?></p>
    <p class="quiz-hint"><?= count($questions) ?> multiple-choice questions · <?= format_duration((int) $quiz['time_limit']) ?> limit</p>

    <form method="post" action="<?= e(url('quiz.php?id=' . $quizId)) ?>" id="quiz-form" data-quiz-form>
      <?= csrf_field() ?>
      <input type="hidden" name="started_at" value="<?= e($startedAt) ?>">
      <input type="hidden" name="elapsed_seconds" value="0" data-elapsed-input>

      <ol class="question-list">
        <?php foreach ($questions as $index => $question): ?>
          <li class="question-block">
            <fieldset>
              <legend>
                <span class="q-num">Q<?= $index + 1 ?></span>
                <?= e($question['question_text']) ?>
              </legend>
              <div class="option-list">
                <?php foreach ($question['options'] as $option): ?>
                  <label class="option-item">
                    <input type="radio"
                           name="q[<?= (int) $question['id'] ?>]"
                           value="<?= (int) $option['id'] ?>"
                           required>
                    <span><?= e($option['option_text']) ?></span>
                  </label>
                <?php endforeach; ?>
              </div>
            </fieldset>
          </li>
        <?php endforeach; ?>
      </ol>

      <div class="quiz-submit-bar">
        <button class="btn btn-primary btn-lg" type="submit" data-submit-quiz>Submit answers</button>
      </div>
    </form>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
