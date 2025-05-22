<?php
session_start();

require_once(__DIR__ . '/../templates/common-tpl.php');
require_once(__DIR__ . '/../database/db-connection.php');
require_once(__DIR__ . '/../templates/editprofile-tpl.php');
require_once(__DIR__ . '/../api/update-password.php');
require_once(__DIR__ . '/../functions/image-handler.php');
require_once(__DIR__ . '/../api/edit-profile.php');

$db = getDatabase();

$userId = $_SESSION['user_id'];

//confirmar isto
if (!isset($_SESSION['user_id']) && User::isFreelancer($db,$userId)) {
    header("Location: ../login.php");
    exit();
}


$passwordErrors = [];
 $error = "";

try {

    $freelancer = User::getUserById($db, $userId);

    if (!$freelancer and !isFreelancer($db,$userId)) {
        die("Freelancer não encontrado.");
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['new_password']) && isset($_POST['confirm_new_password'])) {
        $passwordErrors = UpdatePassword($db,$userId,$_POST['new_password'],$_POST['new_password']);
    }
    // Atualizar dados do perfil (POST do formulário principal)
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
        updateFreelancerProfile($db,$freelancer->id,$name,$username,$bio,$location, $profilePic);

<<<<<<< HEAD
        $error = updateFreelancerProfile($db,$freelancer->id,$name,$username,$bio,$location);

        if($error === ""){
        header("Location: freelancerprofile.php?id=" . $freelancer->id);
=======
        header("Location: freelancerprofile.php?id=$userId");
>>>>>>> 6049c6c1e78c03d338f1951b066cc07a46a7cd96
        exit();
        }
    }

} catch (PDOException $e) {
    die("Erro ao conectar ao banco de dados: " . $e->getMessage());
}

drawHeader("index");
drawEditFreelancerProfile($freelancer,$passwordErrors, $error);
drawFooter();
?>

<script src="../javascript/edit-profile.js"></script>
<!-- falta editar fuso horario -->
<script>
document.addEventListener('DOMContentLoaded', function() {
  <?php if (!empty($passwordErrors)): ?>
    openPasswordModal();
  <?php endif; ?>
});
</script>