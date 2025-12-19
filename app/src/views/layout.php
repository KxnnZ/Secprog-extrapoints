<?php

$user = $user ?? null;
$flash_error = get_flash('error');
$flash_success = get_flash('success');
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Secure Auth Demo</title>
  <link rel="stylesheet" href="/style.css">
</head>
<body>
  <header class="site-header">
    <div class="container">
      <div class="brand">SecProg Auth</div>
      <nav>
        <a href="/">Home</a>
        <?php if ($user): ?>
          <form class="inline" method="post" action="/logout">
            <input type="hidden" name="csrf_token" value="<?= escape(csrf_token()) ?>">
            <button type="submit">Logout</button>
          </form>
        <?php else: ?>
          <a href="/login">Login</a>
          <a href="/register">Register</a>
        <?php endif; ?>
      </nav>
    </div>
  </header>

  <main class="container">
    <?php if ($flash_error): ?>
      <div class="flash error"><?= escape($flash_error) ?></div>
    <?php endif; ?>
    <?php if ($flash_success): ?>
      <div class="flash success"><?= escape($flash_success) ?></div>
    <?php endif; ?>

    <?php require __DIR__ . '/' . $view . '.php'; ?>
  </main>
</body>
</html>