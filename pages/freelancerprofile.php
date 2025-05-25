<?php
declare(strict_types=1);
session_start();

require_once(__DIR__ . '/../templates/common-tpl.php');
require_once(__DIR__ . '/../database/db-connection.php');
require_once(__DIR__ . '/../templates/profile-tpl.php');
require_once(__DIR__ . '/../classes/service-class.php');
require_once(__DIR__ . '/../classes/user-class.php');


$db = getDatabase();

// Obter o id do freelancer por GET
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("ID de freelancer inválido.");
}
$freelancerId = (int)$_GET['id'];

// Utilizador autenticado (pode ser null)
$currentUser = null;
if (isset($_SESSION['user_id'])) {
    $currentUser = User::getUserById($db, (int)$_SESSION['user_id']);
    User::calculateUserRating($db, $freelancerId);
}

$freelancer = User::getUserById($db, $freelancerId);
$services = Service::getServicesByProviderId($db, $freelancerId);

drawHeader("index",["profile-tab"]);
drawFreelancerProfile($freelancer, $services, $currentUser);
?>
<input type="hidden" id="csrf-token" value="<?= $_SESSION['csrf_token'] ?? '' ?>">

<?php
drawFooter();
?>