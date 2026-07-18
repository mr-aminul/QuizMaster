<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/config/config.php';
require_admin();

$quizId = (int) ($_GET['quiz_id'] ?? $_POST['quiz_id'] ?? 0);
$quiz = get_quiz($quizId, false);

if ($quiz === null) {
    flash('error', 'Quiz not found.');
    redirect('admin/quizzes.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = (string) ($_POST['action'] ?? '');

    if ($action === 'delete') {
        $questionId = (int) ($_POST['question_id'] ?? 0);
        $stmt = db()->prepare('DELETE FROM questions WHERE id = ? AND quiz_id = ?');
        $stmt->execute([$questionId, $quizId]);
        flash('success', 'Question deleted.');
        redirect('admin/questions.php?quiz_id=' . $quizId);
    }

    if ($action === 'save') {
        $questionText = trim((string) ($_POST['question_text'] ?? ''));
        $points = max(1, (int) ($_POST['points'] ?? 1));
        $options = $_POST['options'] ?? [];
        $correct = (int) ($_POST['correct'] ?? -1);
        $editId = (int) ($_POST['question_id'] ?? 0);

        $cleanOptions = [];
        if (is_array($options)) {
            foreach ($options as $text) {
                $text = trim((string) $text);
                if ($text !== '') {
                    $cleanOptions[] = $text;
                }
            }
        }

        if ($questionText === '' || count($cleanOptions) < 2) {
            $error = 'Enter a question and at least two options.';
        } elseif ($correct < 0 || $correct >= count($cleanOptions)) {
            $error = 'Select the correct option.';
        } else {
            $pdo = db();
            $pdo->beginTransaction();
            try {
                if ($editId > 0) {
                    $stmt = $pdo->prepare(
                        'UPDATE questions SET question_text = ?, points = ? WHERE id = ? AND quiz_id = ?'
                    );
                    $stmt->execute([$questionText, $points, $editId, $quizId]);
                    $pdo->prepare('DELETE FROM options WHERE question_id = ?')->execute([$editId]);
                    $questionId = $editId;
                } else {
                    $maxStmt = $pdo->prepare('SELECT COALESCE(MAX(sort_order), 0) + 1 FROM questions WHERE quiz_id = ?');
                    $maxStmt->execute([$quizId]);
                    $order = (int) $maxStmt->fetchColumn();

                    $stmt = $pdo->prepare(
                        'INSERT INTO questions (quiz_id, question_text, points, sort_order) VALUES (?, ?, ?, ?)'
                    );
                    $stmt->execute([$quizId, $questionText, $points, $order]);
                    $questionId = (int) $pdo->lastInsertId();
                }

                $optStmt = $pdo->prepare(
                    'INSERT INTO options (question_id, option_text, is_correct, sort_order) VALUES (?, ?, ?, ?)'
                );
                foreach ($cleanOptions as $index => $text) {
                    $optStmt->execute([$questionId, $text, $index === $correct ? 1 : 0, $index + 1]);
                }

                $pdo->commit();
                flash('success', $editId > 0 ? 'Question updated.' : 'Question added.');
                redirect('admin/questions.php?quiz_id=' . $quizId);
            } catch (Throwable $e) {
                $pdo->rollBack();
                $error = 'Could not save question. Please try again.';
            }
        }
    }
}

$questions = get_quiz_questions($quizId);
$editQuestion = null;
$editId = (int) ($_GET['edit'] ?? 0);
if ($editId > 0) {
    foreach ($questions as $question) {
        if ((int) $question['id'] === $editId) {
            $editQuestion = $question;
            break;
        }
    }
}

$pageTitle = 'Manage Questions';
$bodyClass = 'page-admin';
require dirname(__DIR__) . '/includes/header.php';
?>

<section class="section">
  <div class="container">
    <div class="section-head admin-head">
      <div>
        <h1><?= e($quiz['title']) ?></h1>
        <p>Add and edit multiple-choice questions for this quiz.</p>
      </div>
      <a class="btn btn-ghost" href="<?= e(url('admin/quizzes.php')) ?>">Back to quizzes</a>
    </div>

    <?php if ($error !== ''): ?>
      <div class="alert alert-error" role="alert"><?= e($error) ?></div>
    <?php endif; ?>

    <div class="admin-split">
      <div class="admin-form-panel">
        <h2><?= $editQuestion ? 'Edit question' : 'Add question' ?></h2>
        <form method="post" class="admin-form">
          <?= csrf_field() ?>
          <input type="hidden" name="action" value="save">
          <input type="hidden" name="quiz_id" value="<?= $quizId ?>">
          <input type="hidden" name="question_id" value="<?= $editQuestion ? (int) $editQuestion['id'] : 0 ?>">

          <div class="field">
            <label for="question_text">Question</label>
            <textarea id="question_text" name="question_text" rows="3" required><?= e($editQuestion['question_text'] ?? '') ?></textarea>
          </div>
          <div class="field">
            <label for="points">Points</label>
            <input type="number" id="points" name="points" min="1" max="100" value="<?= (int) ($editQuestion['points'] ?? 1) ?>" required>
          </div>

          <?php
          $optionValues = ['', '', '', ''];
          $correctIndex = 0;
          if ($editQuestion) {
              foreach ($editQuestion['options'] as $i => $opt) {
                  if ($i < 4) {
                      $optionValues[$i] = $opt['option_text'];
                      if ((int) $opt['is_correct'] === 1) {
                          $correctIndex = $i;
                      }
                  }
              }
          }
          ?>

          <fieldset class="options-fieldset">
            <legend>Options (select the correct one)</legend>
            <?php for ($i = 0; $i < 4; $i++): ?>
              <div class="option-admin-row">
                <label class="radio-inline">
                  <input type="radio" name="correct" value="<?= $i ?>" <?= $correctIndex === $i ? 'checked' : '' ?> <?= $i < 2 ? 'required' : '' ?>>
                  <span class="sr-only">Mark option <?= $i + 1 ?> correct</span>
                </label>
                <input type="text" name="options[]" value="<?= e($optionValues[$i]) ?>" placeholder="Option <?= $i + 1 ?>" <?= $i < 2 ? 'required' : '' ?>>
              </div>
            <?php endfor; ?>
          </fieldset>

          <div class="form-actions">
            <button class="btn btn-primary" type="submit"><?= $editQuestion ? 'Update question' : 'Add question' ?></button>
            <?php if ($editQuestion): ?>
              <a class="btn btn-ghost" href="<?= e(url('admin/questions.php?quiz_id=' . $quizId)) ?>">Cancel edit</a>
            <?php endif; ?>
          </div>
        </form>
      </div>

      <div class="admin-list-panel">
        <h2>Questions (<?= count($questions) ?>)</h2>
        <?php if ($questions === []): ?>
          <p class="muted">No questions yet. Add the first one.</p>
        <?php else: ?>
          <ol class="admin-question-list">
            <?php foreach ($questions as $index => $question): ?>
              <li>
                <div class="admin-q-head">
                  <strong>Q<?= $index + 1 ?>.</strong> <?= e($question['question_text']) ?>
                  <span class="muted"><?= (int) $question['points'] ?> pt</span>
                </div>
                <ul>
                  <?php foreach ($question['options'] as $option): ?>
                    <li class="<?= (int) $option['is_correct'] === 1 ? 'correct-opt' : '' ?>">
                      <?= e($option['option_text']) ?>
                      <?= (int) $option['is_correct'] === 1 ? ' ✓' : '' ?>
                    </li>
                  <?php endforeach; ?>
                </ul>
                <div class="actions">
                  <a href="<?= e(url('admin/questions.php?quiz_id=' . $quizId . '&edit=' . $question['id'])) ?>">Edit</a>
                  <form method="post" class="inline-form" onsubmit="return confirm('Delete this question?');">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="quiz_id" value="<?= $quizId ?>">
                    <input type="hidden" name="question_id" value="<?= (int) $question['id'] ?>">
                    <button type="submit" class="link-btn danger">Delete</button>
                  </form>
                </div>
              </li>
            <?php endforeach; ?>
          </ol>
        <?php endif; ?>
      </div>
    </div>
  </div>
</section>

<?php require dirname(__DIR__) . '/includes/footer.php'; ?>
