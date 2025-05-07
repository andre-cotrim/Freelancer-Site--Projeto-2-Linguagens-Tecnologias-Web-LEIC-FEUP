<?php
require_once(__DIR__ . '/../templates/common-tpl.php');
session_start();

$message = "";
$success = isset($_GET['success']) && $_GET['success'] == 1;

try {
    $pdo = new PDO('sqlite:' . __DIR__ . '/../database/database.db');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $email = trim($_POST['email']);
        $password = $_POST['password'];

        if (empty($email) || empty($password)) {
            $message = "✖ Todos os campos são obrigatórios.";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $message = "✖ Email inválido.";
        } else {
            $stmt = $pdo->prepare("SELECT * FROM USER WHERE email = :email");
            $stmt->bindParam(':email', $email);
            $stmt->execute();
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($user && password_verify($password, $user['password_hash'])){
                $_SESSION['user_id'] = $user['id'];
                header('Location: ../../index.php');
            } else {
                $message = "✖ Email ou senha incorretos.";
            }
        }
    }
} catch (PDOException $e) {
    $message = "✖ Erro ao conectar ao banco de dados: " . htmlspecialchars($e->getMessage());
} catch (Exception $e) {
    $message = "✖ Ocorreu um erro: " . htmlspecialchars($e->getMessage());
}

$filename = pathinfo(__FILE__, PATHINFO_FILENAME);
drawHeader($filename);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="/../css/login.css">
</head>
<body>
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
    <input type="password"  id="password" name="password" required>
    <button type="submit" class="submit-auth">Login</button>
    <div class="message">
    <?php if (!empty($message)): ?>
    <div class="message">
        <?= $message ?>
    </div>
<?php endif; ?>
    </div>
    <a href="../register/register.php"  class="register-link" >Dont have account yet</a>
</fieldset>
    </form>
</body>
</html>

<?php
drawFooter();
?>