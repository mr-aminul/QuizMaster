<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/config/config.php';
require_admin();

$id = (int) ($_GET['id'] ?? 0);
$categories = get_categories();
$quiz = [
    'title' => '',
    'description' => '',
    'category_id' => $categories[0]['id'] ?? 1,
    'time_limit' => 300,
    'is_published' => 1,
];

if ($id > 0) {
    $existing = get_quiz($id, false);
    if ($existing === null) {
        flash('error', 'Quiz not found.');
        redirect('admin/quizzes.php');
    }
    $quiz = $existing;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $title = trim((string) ($_POST['title'] ?? ''));
    $description = trim((string) ($_POST['description'] ?? ''));
    $categoryId = (int) ($_POST['category_id'] ?? 0);
    $timeLimit = (int) ($_POST['time_limit'] ?? 300);
    $isPublished = isset($_POST['is_published']) ? 1 : 0;

    $quiz = [
        'title' => $title,
        'description' => $description,
        'category_id' => $categoryId,
        'time_limit' => $timeLimit,
        'is_published' => $isPublished,
    ];

    if ($title === '' || $description === '' || $categoryId < 1 || $timeLimit < 30) {
        $error = 'Please fill all fields. Time limit must be at least 30 seconds.';
    } else {
        if ($id > 0) {
            $stmt = db()->prepare(
                'UPDATE quizzes SET category_id = ?, title = ?, description = ?, time_limit = ?, is_published = ? WHERE id = ?'
            );
            $stmt->execute([$categoryId, $title, $description, $timeLimit, $isPublished, $id]);
            flash('success', 'Quiz updated.');
            redirect('admin/quizzes.php');
        }

        $stmt = db()->prepare(
            'INSERT INTO quizzes (category_id, title, description, time_limit, is_published, created_by)
             VALUES (?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $categoryId,
            $title,
            $description,
            $timeLimit,
            $isPublished,
            (int) current_user()['id'],
        ]);
        $newId = (int) db()->lastInsertId();
        flash('success', 'Quiz created. Add questions next.');
        redirect('admin/questions.php?quiz_id=' . $newId);
    }
}

$pageTitle = $id > 0 ? 'Edit Quiz' : 'New Quiz';
$bodyClass = 'page-admin';
require dirname(__DIR__) . '/includes/header.php';
?>

<section class="section">
  <div class="container narrow">
    <div class="section-head">
      <h1><?= e($pageTitle) ?></h1>
      <p>Set title, category, timer, and publish status.</p>
    </div>

    <div class="admin-nav">
      <a href="<?= e(url('admin/index.php')) ?>">Overview</a>
      <a class="is-active" href="<?= e(url('admin/quizzes.php')) ?>">Quizzes</a>
      <a href="<?= e(url('admin/users.php')) ?>">Users</a>
    </div>

    <?php if ($error !== ''): ?>
      <div class="alert alert-error" role="alert"><?= e($error) ?></div>
    <?php endif; ?>

    <form method="post" class="admin-form" action="">
      <?= csrf_field() ?>
      <div class="field">
        <label for="title">Title</label>
        <input type="text" id="title" name="title" value="<?= e((string) $quiz['title']) ?>" required maxlength="160">
      </div>
      <div class="field">
        <label for="description">Description</label>
        <textarea id="description" name="description" rows="4" required><?= e((string) $quiz['description']) ?></textarea>
      </div>
      <div class="field">
        <label for="category_id">Category</label>
        <select id="category_id" name="category_id" required>
          <?php foreach ($categories as $category): ?>
            <option value="<?= (int) $category['id'] ?>" <?= (int) $quiz['category_id'] === (int) $category['id'] ? 'selected' : '' ?>>
              <?= e($category['name']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="field">
        <label for="time_limit">Time limit (seconds)</label>
        <input type="number" id="time_limit" name="time_limit" min="30" max="7200" value="<?= (int) $quiz['time_limit'] ?>" required>
        <span class="hint">Example: 300 = 5 minutes</span>
      </div>
      <div class="field checkbox-field">
        <label>
          <input type="checkbox" name="is_published" value="1" <?= (int) $quiz['is_published'] === 1 ? 'checked' : '' ?>>
          Published (visible to users)
        </label>
      </div>
      <div class="form-actions">
        <button class="btn btn-primary" type="submit"><?= $id > 0 ? 'Save changes' : 'Create quiz' ?></button>
        <a class="btn btn-ghost" href="<?= e(url('admin/quizzes.php')) ?>">Cancel</a>
      </div>
    </form>
  </div>
</section>

<?php require dirname(__DIR__) . '/includes/footer.php'; ?>
