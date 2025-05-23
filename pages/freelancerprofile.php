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
}

try {
    $freelancer = User::getUserById($db, $freelancerId);
    if (!$freelancer || $freelancer->type != 1) {
        die("Freelancer não encontrado.");
    }
} catch (PDOException $e) {
    die("There was an error, please try again.");
}

drawHeader("index");
$services = Service::getServicesByProviderId($db, $freelancerId);
drawFreelancerProfile($freelancer, $services, $currentUser);
drawFooter();
?>
<script src="../javascript/profile-tab.js" defer></script>
<input type="hidden" id="csrf-token" value="<?= $_SESSION['csrf_token'] ?? '' ?>">
