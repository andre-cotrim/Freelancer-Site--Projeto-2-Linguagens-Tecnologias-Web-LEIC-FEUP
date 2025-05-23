<?php

declare(strict_types=1);
session_start();

require_once(__DIR__ . '/../templates/common-tpl.php');
require_once(__DIR__ . '/../database/db-connection.php');
require_once(__DIR__ . '/../templates/editprofile-tpl.php');
require_once(__DIR__ . '/../api/update-password.php');
require_once(__DIR__ . '/../api/edit-profile.php');

$db = getDatabase();

$userId = $_SESSION['user_id'];

//confirmar isto
if (!isset($_SESSION['user_id']) && User::isFreelancer($db, $userId)) {
    header("Location: ../login.php");
    exit();
}


$passwordErrors = [];
$error = "";

try {

    $freelancer = User::getUserById($db, $userId);

    if (!$freelancer and !User::isFreelancer($db, $userId)) {
        die("Freelancer não encontrado.");
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['new_password']) && isset($_POST['confirm_new_password'])) {
        $passwordErrors = UpdatePassword($db, $userId, $_POST['new_password'], $_POST['new_password']);
    }
    // Atualizar dados do perfil (POST do formulário principal)
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_POST['new_password']) && !isset($_POST['confirm_new_password'])) {
        $name = trim($_POST['name']);
        $username = trim($_POST['username']);
        $bio = trim($_POST['bio']);
        $location = trim($_POST['location']);
        updateFreelancerProfile($db, $freelancer->id, $name, $username, $bio, $location);

        $error = updateFreelancerProfile($db, $freelancer->id, $name, $username, $bio, $location);

        if ($error === "") {
            header("Location: freelancerprofile.php?id=" . $freelancer->id);

            exit();
        }
    }
} catch (PDOException $e) {
    die("There was an error, please try again.");
}

drawHeader("index");
drawEditFreelancerProfile($freelancer, $passwordErrors, $error);
drawFooter();
?>

<script src="../javascript/edit-profile.js" defer></script>
<!-- falta editar fuso horario -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        <?php if (!empty($passwordErrors)): ?>
            openPasswordModal();
        <?php endif; ?>
    });
    defer
</script>
<link rel="stylesheet" href="../css/edit-profile.css">
<input type="hidden" id="csrf-token" value="<?= $_SESSION['csrf_token'] ?? '' ?>">
