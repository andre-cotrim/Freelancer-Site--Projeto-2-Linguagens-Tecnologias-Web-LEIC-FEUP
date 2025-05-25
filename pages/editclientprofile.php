<?php

declare(strict_types=1);
session_start();

require_once(__DIR__ . '/../templates/common-tpl.php');
require_once(__DIR__ . '/../database/db-connection.php');
require_once(__DIR__ . '/../templates/editprofile-tpl.php');


$error=[];

if (!isset($_SESSION['user_id'])) {
    header("Location: /../pages/login.php");
    exit();
}
    $db = getDatabase();
    $userId = $_SESSION['user_id'];

    $client = User::getUserById($db, $userId);

    if (!$client) {
        die("Client not found.");
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_POST['new_password']) && !isset($_POST['confirm_new_password'])) {
        $name = trim($_POST['name']);
        $username = trim($_POST['username']);
        $bio = trim($_POST['bio']);
        $location = trim($_POST['location']);
        $email = trim($_POST['email']);
        $timezone = trim($_POST['timezone']);
        $error = User::updateClientProfile($db, $userId, $name, $username, $bio, $location,$email,$timezone);

        if (empty($error)) {
            header("Location: clientprofile.php");
            exit();
        }
    } 

drawHeader("index",["edit-profile"],["edit-profile"]);
?>
<body class="bg">
<?php
drawEditClientProfile($client, $error);
?>
<input type="hidden" id="csrf-token" value="<?= $_SESSION['csrf_token'] ?? '' ?>">
</body>
<?php
drawFooter();
?>