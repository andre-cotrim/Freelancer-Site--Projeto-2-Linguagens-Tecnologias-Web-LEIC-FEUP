<?php
session_start();

require_once(__DIR__ . '/../templates/common-tpl.php');
require_once(__DIR__ . '/../database/db-connection.php');
require_once(__DIR__ . '/../templates/editprofile-tpl.php');
require_once(__DIR__ . '/../api/update-password.php');
require_once(__DIR__ . '/../api/edit-profile.php');

$pdo = getDatabase();


if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

$userIsLoggedIn = true;
$userIsFreelancer = true;
$passwordErrors = [];

try {

    $userId = $_SESSION['user_id'];

    $freelancer = User::getUserById($pdo, $userId);

    if (!$freelancer and !isFreelancer($pdo,$userId)) {
        die("Freelancer não encontrado.");
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['new_password']) && isset($_POST['confirm_new_password'])) {
        UpdatePassword($pdo,$userId,$_POST['new_password'],$_POST['new_password']);
    }
    // Atualizar dados do perfil (POST do formulário principal)
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_POST['new_password']) && !isset($_POST['confirm_new_password'])) {
        $name = trim($_POST['name']);
        $username = trim($_POST['username']);
        $bio = trim($_POST['bio']);
        $location = trim($_POST['location']);
        // $profilePic = $freelancer['profile_pic']; 

        updateFreelancerProfile($pdo,$userId,$name,$username,$bio,$location);

        header("Location: freelancerprofile.php");
        exit();
    }

} catch (PDOException $e) {
    die("Erro ao conectar ao banco de dados: " . htmlspecialchars($e->getMessage()));
}

drawHeader("editprofile");
drawEditFreelancerProfile((array)$freelancer,$passwordErrors);
drawFooter();
?>

<script src="../javascript/edit-profile.js"></script>