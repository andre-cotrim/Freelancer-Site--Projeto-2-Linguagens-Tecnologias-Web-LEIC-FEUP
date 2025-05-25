<?php
declare(strict_types=1);
session_start();

require_once(__DIR__ . '/../templates/common-tpl.php');
require_once(__DIR__ . '/../database/db-connection.php');
require_once(__DIR__ . '/../templates/profile-tpl.php');
require_once(__DIR__ . '/../classes/service-class.php');
require_once(__DIR__ . '/../classes/user-class.php');


$db = getDatabase();

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $freelancerId = (int)$_GET['id'];
} elseif (isset($_SESSION['user_id'])) {
    $freelancerId = (int)$_SESSION['user_id'];
} else {
    // Se não houver sessão nem id, redireciona para login
    header("Location: ../pages/login.php");
    exit();
}

// Utilizador autenticado (pode ser null)
$currentUser = null;
if (isset($_SESSION['user_id'])) {
    $currentUser = User::getUserById($db, (int)$_SESSION['user_id']);
    User::calculateUserRating($db, $freelancerId);
}

$freelancer = User::getUserById($db, $freelancerId);
$services = Service::getServicesByProviderId($db, $freelancerId);

drawHeader("index",["profile-tab"]);
$services = Service::getServicesByProviderId($db, $freelancerId);
?>
<body class="bg">
<?php
drawFreelancerProfile($freelancer, $services, $currentUser);
?>
<input type="hidden" id="csrf-token" value="<?= $_SESSION['csrf_token'] ?? '' ?>">
</body>
<?php
drawFooter();
?>