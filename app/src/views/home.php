<section class="card">
  <h1>Secure Login/Register Demo</h1>
  <?php if ($user): ?>
    <p>Welcome back, <strong><?= escape($user['email']) ?></strong>.</p>
    <p class="muted">Last login: <?= escape($user['last_login_at'] ?? 'first login') ?></p>
  <?php else: ?>
    <p>Use the links above to create an account or log in.</p>
  <?php endif; ?>
</section>