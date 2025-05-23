<?php

declare(strict_types=1);
require_once(__DIR__ . '/../templates/common-tpl.php');
require_once(__DIR__ . '/../database/db-connection.php');
require_once(__DIR__ . '/../templates/profile-tpl.php');

session_start();
$pdo = getDatabase();

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

try {

    $userId = $_SESSION['user_id'];

    $client = User::getUserById($pdo, $userId);

    if (!$client) {
        die("Error: Cliente not found.");
    }
} catch (PDOException $e) {
    die("There was an error, please try again.");
}

drawHeader("index");
drawClientProfile($client);
drawFooter();
?>
<script src="../javascript/profile-tab.js" defer></script>
<input type="hidden" id="csrf-token" value="<?= $_SESSION['csrf_token'] ?? '' ?>">
