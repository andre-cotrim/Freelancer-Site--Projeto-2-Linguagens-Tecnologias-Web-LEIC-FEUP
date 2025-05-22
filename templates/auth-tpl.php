<?php
    declare(strict_types = 1);
    require_once(__DIR__ . '/../database/db-connection.php');
    require_once(__DIR__ . '/../database/db-connection.php');
    session_start();
  
  function drawLogin(string $message = "", string $type = "error"): void { ?>
  <h1>Welcome Back!</h1>
  <form action="login.php" method="POST" class="auth-form">
    <fieldset>
      <legend>Login</legend>
      <label for="email">Email</label>
      <input type="email" id="email" name="email" required>
      <label for="password">Password</label>
      <input type="password" id="password" name="password" required>
      <button type="submit" class="submit-auth">Login</button>
      <?php if (!empty($message)): ?>
      <div class="message <?= $type ?>">
        <?= $message ?>
      </div>
      <?php endif; ?>
      <a href="../pages/register.php" class="link">Dont have account yet</a>
    </fieldset>
  </form>
<?php }

 function drawRegister(string $message = ""): void { ?>
    <h1>Welcome! Create your account to get started</h1>

  <div class="form-wrapper">
    <!-- Formulário -->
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
        <a href="../pages/login.php" class="link">I have account already</a>
      </fieldset>
    </form>

    <?php if (!empty($message)): ?>
      <div class="message <?= strpos($message, 'success') !== false ? 'success' : 'error' ?>">
        <?= $message ?>
      </div>
    <?php endif; ?>
  </div>
<?php } ?>
