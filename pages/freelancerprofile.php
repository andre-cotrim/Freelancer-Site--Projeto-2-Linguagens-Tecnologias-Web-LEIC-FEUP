<?php
declare(strict_types = 1);

require_once(__DIR__ . '/../templates/common-tpl.php');
require_once(__DIR__ . '/../database/db-connection.php');
require_once(__DIR__ . '/../templates/profile-tpl.php');
require_once(__DIR__ .'/../classes/service-class.php');

session_start();
$db = getDatabase();
$userIsLoggedIn = true;

if (!isset($_SESSION['user_id']) && User::isFreelancer($db, $_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

try {
    $userId = $_SESSION['user_id'];

    $freelancer = User::getUserById($db, $userId); 

    if (!$freelancer and !isFreelancer($db,$userId)) {
        die("Erro: Freelancer não encontrado.");
    }

} catch (PDOException $e) {
    die("Erro ao conectar ao banco de dados: " . e->getMessage());
}

//$filename = pathinfo(__FILE__, PATHINFO_FILENAME);
drawHeader("profile");
$services = Service::getServicesByProviderId($db,$userId);
drawFreelancerProfile($freelancer, $services, $freelancer);
drawFooter();
?>
<script src="../javascript/profile-tab.js"></script>