<?php
declare(strict_types = 1);

require_once(__DIR__ . '/../templates/common-tpl.php');
require_once(__DIR__ . '/../database/db-connection.php');
require_once(__DIR__ . '/../templates/profile-tpl.php');

session_start();
$pdo = getDatabase();
$userIsLoggedIn = true;

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

try {
    $userId = $_SESSION['user_id'];

    $freelancer = User::getUserById($pdo, $userId); 

    if (!$freelancer and !isFreelancer($pdo,$userId)) {
        die("Erro: Freelancer não encontrado.");
    }

} catch (PDOException $e) {
    die("Erro ao conectar ao banco de dados: " . e->getMessage());
}

//$filename = pathinfo(__FILE__, PATHINFO_FILENAME);
drawHeader("profile");
drawFreelancerProfile($freelancer);
drawFooter();
?>
<script src="../javascript/profile-tab.js"></script>