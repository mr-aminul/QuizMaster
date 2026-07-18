<?php declare(strict_types=1); ?>
    </main>

    <footer class="site-footer">
      <div class="container footer-inner">
        <div>
          <p class="footer-brand"><?= e(APP_NAME) ?></p>
          <p class="footer-copy">Learn faster with timed quizzes, instant scores, and friendly competition.</p>
        </div>
        <div class="footer-links">
          <a href="<?= e(url('quizzes.php')) ?>">Browse quizzes</a>
          <a href="<?= e(url('leaderboard.php')) ?>">Leaderboard</a>
          <a href="<?= e(url('login.php')) ?>">Account</a>
        </div>
      </div>
      <div class="container footer-meta">
        <p>&copy; <?= date('Y') ?> <?= e(APP_NAME) ?>. University project.</p>
      </div>
    </footer>
  </div>
  <script src="<?= e(url('assets/js/app.js')) ?>" defer></script>
  <?php if (!empty($extraScripts)): ?>
    <?php foreach ($extraScripts as $script): ?>
      <script src="<?= e(url($script)) ?>" defer></script>
    <?php endforeach; ?>
  <?php endif; ?>
</body>
</html>
