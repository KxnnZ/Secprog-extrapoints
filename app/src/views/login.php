<section class="card">
  <h1>Login</h1>
  <form method="post" action="/login">
    <input type="hidden" name="csrf_token" value="<?= escape(csrf_token()) ?>">
    <label>
      Email
      <input type="email" name="email" autocomplete="email" required>
    </label>
    <label>
      Password
      <input type="password" name="password" autocomplete="current-password" required>
    </label>
    <button type="submit">Sign in</button>
  </form>
</section>