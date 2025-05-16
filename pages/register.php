<?php
require_once(__DIR__ . '/../templates/common-tpl.php');
require_once(__DIR__ . '/../database/db-connection.php');
require_once(__DIR__ . '/../templates/auth-tpl.php');

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $pdo = getDatabase();

        $name = trim($_POST['name']);
        $username = trim($_POST['username']);
        $email = trim($_POST['email']);
        $password = $_POST['password'];
        $confirmPassword = $_POST['confirm_password'];

        // Password restrictions
        $passwordErrors = [];
        if (strlen($password) < 8) {
            $passwordErrors[] = "A password deve ter pelo menos 8 caracteres.";
        }
        if (!preg_match('/[A-Z]/', $password)) {
            $passwordErrors[] = "A password deve conter pelo menos uma letra maiúscula.";
        }
        if (!preg_match('/[a-z]/', $password)) {
            $passwordErrors[] = "A password deve conter pelo menos uma letra minúscula.";
        }
        if (!preg_match('/[0-9]/', $password)) {
            $passwordErrors[] = "A password deve conter pelo menos um número.";
        }
        if (!preg_match('/[\W_]/', $password)) {
            $passwordErrors[] = "A password deve conter pelo menos um símbolo.";
        }

        if (empty($name) || empty($username) || empty($email) || empty($password) || empty($confirmPassword)) {
            $message = "✖ Todos os campos são obrigatórios.";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $message = "✖ Email inválido.";
        } elseif ($password !== $confirmPassword) {
            $message = "✖ As passwords não coincidem.";
        } elseif (!empty($passwordErrors)) {
            $message = "✖<br>" . implode("<br>", $passwordErrors);
        } else {
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM USER WHERE username = :username OR email = :email");
            $stmt->bindParam(':username', $username);
            $stmt->bindParam(':email', $email);
            $stmt->execute();
            $exists = $stmt->fetchColumn();

            if ($exists > 0) {
                $message = "✖ O username ou email já estão em uso.";
            } else {
                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("INSERT INTO USER (name, username, email, password_hash, type) VALUES (:name, :username, :email, :password_hash, 0)");
                $stmt->bindParam(':name', $name);
                $stmt->bindParam(':username', $username);
                $stmt->bindParam(':email', $email);
                $stmt->bindParam(':password_hash', $hashedPassword);
                $stmt->execute();

                header("Location:../pages/login.php?success=1");
                exit();
            }
        }
    } catch (PDOException $e) {
        $message = "✖ Erro ao conectar ao banco de dados: " . htmlspecialchars($e->getMessage());
    }
}

drawHeader("auth");
drawRegister($message);
drawFooter();
?>