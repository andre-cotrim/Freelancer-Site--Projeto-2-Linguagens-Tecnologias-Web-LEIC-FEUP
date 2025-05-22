<?php
session_start();

require_once(__DIR__ . '/../templates/common-tpl.php');
require_once(__DIR__ . '/../database/db-connection.php');
require_once(__DIR__ . '/../templates/editprofile-tpl.php');
require_once(__DIR__ . '/../api/update-password.php');
require_once(__DIR__ . '/../api/edit-profile.php');
require_once(__DIR__ . '/../functions/image-handler.php');

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$passwordErrors = [];
$error = "";
$profilePic = "";

try {
    $db = getDatabase();
    $userId = $_SESSION['user_id'];

     $client = User::getUserById($db, $userId);


    if (!$client) {
        die("Cliente não encontrado.");
    }


    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['new_password']) && isset($_POST['confirm_new_password'])) {
        $passwordErrors = UpdatePassword($db,$userId,$_POST['new_password'],$_POST['new_password']);
    }

     if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_POST['new_password']) && !isset($_POST['confirm_new_password'])) {
        $name = trim($_POST['name']);
        $username = trim($_POST['username']);
        $bio = trim($_POST['bio']);
        $location = trim($_POST['location']);
        if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] === UPLOAD_ERR_OK) {
            $result = storeUploadedImage($_FILES['profile_picture']);
            if ($result['success']) {
                $profilePic = $result['path'];
            } else {
                echo "Error storing image: " . $result['error'];
            }
        }
        $error = updateClientProfile($db,$userId,$name,$username,$bio,$location, $profilePic);

        if($error === ""){
            header("Location: clientprofile.php");
            exit();
        }
    }

} catch (PDOException $e) {
    die("Erro ao conectar ao banco de dados: " . $e->getMessage());
}
drawHeader("index");
drawEditClientProfile($client,$passwordErrors, $error);
drawFooter();
?>

<script src="../javascript/edit-profile.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
  <?php if (!empty($passwordErrors)): ?>
    openPasswordModal();
  <?php endif; ?>
});
</script>
