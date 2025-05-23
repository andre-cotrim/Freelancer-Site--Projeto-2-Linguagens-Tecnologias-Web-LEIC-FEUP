<?php
declare(strict_types=1);
session_start();

require_once(__DIR__ . '/../templates/common-tpl.php');
require_once(__DIR__ . '/../database/db-connection.php');
require_once(__DIR__ . '/../templates/profile-tpl.php');

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$db = getDatabase();

$clientId = null;
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $clientId = (int)$_GET['id'];
} elseif (isset($_SESSION['user_id'])) {
    $clientId = (int)$_SESSION['user_id'];
} else {
    // Se não houver sessão nem id, redireciona para login
    header("Location: ../login.php");
    exit();
}

$client = User::getUserById($db, $clientId);

// Obter o utilizador autenticado (pode ser null)
$currentUser = null;
if (isset($_SESSION['user_id'])) {
    $currentUser = User::getUserById($db, (int)$_SESSION['user_id']);
}

if (!$client) {
    die("Error: Client not found.");
}

drawHeader("index");
drawClientProfile($client, $currentUser);
drawFooter();
?>
<script src="../javascript/profile-tab.js" defer></script>
<input type="hidden" id="csrf-token" value="<?= $_SESSION['csrf_token'] ?? '' ?>">
