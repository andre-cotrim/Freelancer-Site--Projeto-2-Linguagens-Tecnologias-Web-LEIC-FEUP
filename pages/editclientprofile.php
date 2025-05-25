<?php

declare(strict_types=1);
session_start();

require_once(__DIR__ . '/../templates/common-tpl.php');
require_once(__DIR__ . '/../database/db-connection.php');
require_once(__DIR__ . '/../templates/editprofile-tpl.php');


$db = getDatabase();

$userId = $_SESSION['user_id'];

if (!isset($_SESSION['user_id'])) {
    header("Location: ../pages/login.php");
    exit();
}

    $client = User::getUserById($db, $userId);

    if (!$client) {
        die("Client not found.");
    }

drawHeader("index",["edit-profile"],["edit-profile"]);
?>
<body class="bg">
<?php
drawEditClientProfile($client);
?>
<input type="hidden" id="csrf-token" value="<?= $_SESSION['csrf_token'] ?? '' ?>">
</body>
<?php
drawFooter();
?>