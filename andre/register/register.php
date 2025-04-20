<?php
$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Conexão com o banco de dados
        $pdo = new PDO('sqlite:' . __DIR__ . '/../../database/database.db');
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // Obter os dados do formulário
        $name = trim($_POST['name']);
        $username = trim($_POST['username']);
        $email = trim($_POST['email']);
        $password = $_POST['password'];
        $confirmPassword = $_POST['confirm_password'];

        // Validações
        if (empty($name) || empty($username) || empty($email) || empty($password) || empty($confirmPassword)) {
            $message = "✖ Todos os campos são obrigatórios.";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $message = "✖ Email inválido.";
        } elseif ($password !== $confirmPassword) {
            $message = "✖ As senhas não coincidem.";
        } else {
            // Verificar se o username ou email já existem
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM USER WHERE username = :username OR email = :email");
            $stmt->bindParam(':username', $username);
            $stmt->bindParam(':email', $email);
            $stmt->execute();
            $exists = $stmt->fetchColumn();

            if ($exists > 0) {
                $message = "✖ O username ou email já estão em uso.";
            } else {
                $hashedPassword = password_hash($password, PASSWORD_DEFAULT); //nao fazer assim-> ppt
                //nao estamos a defenir id
                $stmt = $pdo->prepare("INSERT INTO USER (name, username, email, password_hash, type) VALUES (:name, :username, :email, :password_hash, 0)"); //confirmar type
                $stmt->bindParam(':name', $name);
                $stmt->bindParam(':username', $username);
                $stmt->bindParam(':email', $email);
                $stmt->bindParam(':password_hash', $hashedPassword);
                $stmt->execute();

                header("Location:../login/login.php?success=1"); //fazer assim?
                exit();
            }
        }
    } catch (PDOException $e) {
        $message = "✖ Erro ao conectar ao banco de dados: " . htmlspecialchars($e->getMessage());
    }
}
?>
?>
<!-- falta exceçoes e melhores defs de segurança -->
 <!-- verificar se ja existe na base de dados o user name -->
  <!-- meter retriçoes palavra passe -->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link rel="stylesheet" href="register.css">
</head>
<body>
    <h1>Welcome! Create your account to get started</h1>
    <form action="register.php" method="POST">
        <fieldset>
            <legend>Login</legend>
    <label for="name">Name</label>
    <input type="text" id="name" name="name" required>
    <label for="username">Username</label>
    <input type="text" id="username" name="username" required>
    <label for="email">Email</label>
    <input type="email" id="email" name="email" required>
    <label for="password">Password</label>
    <input type="password"  id="password" name="password" required>
    <label for="password">Confirm Password</label>
    <input type="password"  id="confirmpassword" name="confirm_password" required>
    <button type="submit">Register</button>
    <div class="message">
    <?php if (!empty($message)): ?>
    <div class="message">
        <?= htmlspecialchars($message) ?>
    </div>
<?php endif; ?>
<a href="../login/login.php"  class="login-link" >I have account already</a>

    </div>
</fieldset>
    </form>
</body>
</html>
<!-- meter criar conta de baixo de welcome back com uma frase -->