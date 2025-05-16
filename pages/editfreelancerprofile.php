<?php
session_start();

require_once(__DIR__ . '/../templates/common-tpl.php');
require_once(__DIR__ . '/../database/db-connection.php');
require_once(__DIR__ . '/../templates/editprofile-tpl.php');

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

$userIsLoggedIn = true;
$userIsFreelancer = true;
$passwordErrors = [];

try {
    $pdo = getDatabase();
    $id = $_SESSION['user_id'];

    $stmt = $pdo->prepare("SELECT name, username, bio, location, profile_pic FROM USER WHERE id = :id");
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
    $freelancer = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$freelancer) {
        die("Freelancer não encontrado.");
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

            header("Location: editfreelancerprofile.php?success=password");
            exit();
        } else {
            // Força o modal a abrir se houver erros
            echo "<script>window.onload = function() { openPasswordModal(); }</script>";
        }
    }

    // Atualizar dados do perfil (POST do formulário principal)
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_POST['new_password']) && !isset($_POST['confirm_new_password'])) {
        $name = trim($_POST['name']);
        $username = trim($_POST['username']);
        $bio = trim($_POST['bio']);
        $location = trim($_POST['location']);
        // $profilePic = $freelancer['profile_pic']; 

        // Verificar se o novo username já existe na base de dados
        $stmt = $pdo->prepare("SELECT id FROM USER WHERE username = :username AND id != :id");
        $stmt->bindParam(':username', $username, PDO::PARAM_STR);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        $existingUser = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($existingUser) {
            die("Erro: O nome de usuário já está em uso. Escolha outro.");
        }

        $stmt = $pdo->prepare("UPDATE USER SET name = :name, username = :username, bio = :bio, location = :location WHERE id = :id");
        $stmt->bindParam(':name', $name, PDO::PARAM_STR);
        $stmt->bindParam(':username', $username, PDO::PARAM_STR);
        $stmt->bindParam(':bio', $bio, PDO::PARAM_STR);
        $stmt->bindParam(':location', $location, PDO::PARAM_STR);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        header("Location: freelancerprofile.php");
        exit();
    }

} catch (PDOException $e) {
    die("Erro ao conectar ao banco de dados: " . htmlspecialchars($e->getMessage()));
}

drawHeader("editprofile");
drawEditFreelancerProfile($freelancer,$passwordErrors);
drawFooter();
?>

<script src="../javascript/edit-profile.js"></script>