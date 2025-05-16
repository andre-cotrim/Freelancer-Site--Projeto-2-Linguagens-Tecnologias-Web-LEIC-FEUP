<?php
require_once(__DIR__ . '/../templates/common-tpl.php');
require_once(__DIR__ . '/../database/db-connection.php');
require_once(__DIR__ . '/../templates/editprofile-tpl.php');

session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

$userIsLoggedIn = true;
$passwordErrors = [];

try {
    $pdo = getDatabase();
    $id = $_SESSION['user_id'];

    $stmt = $pdo->prepare("SELECT name, username, location, profile_pic FROM USER WHERE id = :id");
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
    $client = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$client) {
        die("Cliente não encontrado.");
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['new_password']) && isset($_POST['confirm_new_password'])) {
        $new_password = $_POST['new_password'] ?? '';
        $confirm_new_password = $_POST['confirm_new_password'] ?? '';

        // Restrições de password
        if (strlen($new_password) < 8) {
            $passwordErrors[] = "A password deve ter pelo menos 8 caracteres.";
        }
        if (!preg_match('/[A-Z]/', $new_password)) {
            $passwordErrors[] = "A password deve conter pelo menos uma letra maiúscula.";
        }
        if (!preg_match('/[a-z]/', $new_password)) {
            $passwordErrors[] = "A password deve conter pelo menos uma letra minúscula.";
        }
        if (!preg_match('/[0-9]/', $new_password)) {
            $passwordErrors[] = "A password deve conter pelo menos um número.";
        }
        if (!preg_match('/[\W_]/', $new_password)) {
            $passwordErrors[] = "A password deve conter pelo menos um símbolo.";
        }
        if ($new_password !== $confirm_new_password) {
            $passwordErrors[] = "As passwords não coincidem.";
        }

        if (empty($passwordErrors)) {
            $hashedPassword = password_hash($new_password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("UPDATE USER SET password = :password WHERE id = :id");
            $stmt->bindParam(':password', $hashedPassword, PDO::PARAM_STR);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();

            header("Location: editclientprofile.php?success=password");
            exit();
        } else {
            echo "<script>window.onload = function() { openPasswordModal(); }</script>";
        }
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_POST['new_password']) && !isset($_POST['confirm_new_password'])) {
        $name = trim($_POST['name']);
        $username = trim($_POST['username']);
        $location = trim($_POST['location']);
        //falta profilepic

        $stmt = $pdo->prepare("SELECT id FROM USER WHERE username = :username AND id != :id");
        $stmt->bindParam(':username', $username, PDO::PARAM_STR);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        $existingUser = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($existingUser) {
            die("Erro: O nome de usuário já está em uso. Escolha outro.");
        }

        $stmt = $pdo->prepare("UPDATE USER SET name = :name, username = :username, location = :location WHERE id = :id");
        $stmt->bindParam(':name', $name, PDO::PARAM_STR);
        $stmt->bindParam(':username', $username, PDO::PARAM_STR);
        $stmt->bindParam(':location', $location, PDO::PARAM_STR);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        header("Location: client.php");
        exit();
    }

} catch (PDOException $e) {
    die("Erro ao conectar ao banco de dados: " . htmlspecialchars($e->getMessage()));
}
drawHeader("editprofile");
drawEditClientProfile($client,$passwordErrors);
drawFooter();
?>

<script src="../javascript/edit-profile.js"></script>