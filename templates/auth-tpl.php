<?php
    declare(strict_types = 1);
    require_once(__DIR__ . '/../database/db-connection.php');
?>

<?php function drawLogin(string $message = "", bool $success = false): void { ?>
  <h1>Welcome Back!</h1>
  <?php if ($success): ?>
    <div class="success">✅ Account created successfully! You can now log in.</div>
  <?php endif; ?>
  <form action="login.php" method="POST" class="auth-form">
    <fieldset>
      <legend>Login</legend>
      <label for="email">Email</label>
      <input type="email" id="email" name="email" required>
      <label for="password">Password</label>
      <input type="password" id="password" name="password" required>
      <button type="submit" class="submit-auth">Login</button>
      <?php if (!empty($message)): ?>
        <div class="message"><?= $message ?></div>
      <?php endif; ?>
      <a href="../pages/register.php" class="link">Dont have account yet</a>
    </fieldset>
  </form>
<?php } ?>

<?php function drawRegister(string $message = ""): void { ?>
  <h1>Welcome! Create your account to get started</h1>
  <form action="register.php" method="POST" class="auth-form">
    <fieldset>
      <legend>Register</legend>
      <label for="name">Name</label>
      <input type="text" id="name" name="name" required>
      <label for="username">Username</label>
      <input type="text" id="username" name="username" required>
      <label for="email">Email</label>
      <input type="email" id="email" name="email" required>
      <label for="password">Password</label>
      <input type="password" id="password" name="password" required>
      <label for="confirm_password">Confirm Password</label>
      <input type="password" id="confirm_password" name="confirm_password" required>
      <button type="submit" class="submit-auth">Register</button>
      <?php if (!empty($message)): ?>
        <div class="message"><?= $message ?></div>
      <?php endif; ?>
      <a href="../pages/login.php" class="link">I have account already</a>
    </fieldset>
  </form>
<?php } ?>
