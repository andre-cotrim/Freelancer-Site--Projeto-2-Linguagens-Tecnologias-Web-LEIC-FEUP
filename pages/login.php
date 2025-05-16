<?php
session_start();

require_once(__DIR__ . '/../templates/common-tpl.php');
require_once(__DIR__ . '/../database/db-connection.php');
require_once(__DIR__ . '/../templates/auth-tpl.php');

$message = "";
$success = isset($_GET['success']) && $_GET['success'] == 1;

try {
    $pdo = getDatabase();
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
    $message = "✖ Erro ao conectar ao banco de dados: " .$e->getMessage();
} catch (Exception $e) {
    $message = "✖ Ocorreu um erro: " . $e->getMessage();
}

//$filename = pathinfo(__FILE__, PATHINFO_FILENfieldsetAME);
drawHeader("auth");
drawLogin($message, $success);
drawFooter();
?>