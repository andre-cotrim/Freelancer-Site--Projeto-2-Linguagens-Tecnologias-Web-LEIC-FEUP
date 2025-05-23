<?php

declare(strict_types=1);
session_start();

require_once(__DIR__ . '/../templates/common-tpl.php');
require_once(__DIR__ . '/../database/db-connection.php');
require_once(__DIR__ . '/../templates/editprofile-tpl.php');
require_once(__DIR__ . '/../api/update-password.php');
require_once(__DIR__ . '/../api/edit-profile.php');

$error="";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}
    $db = getDatabase();
    $userId = $_SESSION['user_id'];

    $client = User::getUserById($db, $userId);

    if (!$client) {
        die("Cliente não encontrado.");
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_POST['new_password']) && !isset($_POST['confirm_new_password'])) {
        $name = trim($_POST['name']);
        $username = trim($_POST['username']);
        $bio = trim($_POST['bio']);
        $location = trim($_POST['location']);
        $error = updateClientProfile($db, $userId, $name, $username, $bio, $location);

        if ($error === "") {
            header("Location: clientprofile.php");
            exit();
        }
    } 

drawHeader("index");
drawEditClientProfile($client, $error);
drawFooter();
?>
<script src="../javascript/edit-profile.js" defer></script>

<script>

</script>
<link rel="stylesheet" href="../css/edit-profile.css">
<input type="hidden" id="csrf-token" value="<?= $_SESSION['csrf_token'] ?? '' ?>">
