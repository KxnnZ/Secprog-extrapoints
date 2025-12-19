<section class="card">
  <h1>Register</h1>
  <form method="post" action="/register">
    <input type="hidden" name="csrf_token" value="<?= escape(csrf_token()) ?>">
    <label>
      Email
      <input type="email" name="email" autocomplete="email" required>
    </label>
    <label>
      Password
      <input type="password" name="password" autocomplete="new-password" required minlength="8">
    </label>
    <label>
      Confirm password
      <input type="password" name="confirm" autocomplete="new-password" required minlength="8">
    </label>
    <button type="submit">Create account</button>
  </form>
</section>