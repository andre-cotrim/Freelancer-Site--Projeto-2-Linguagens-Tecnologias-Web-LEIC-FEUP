<?php

declare(strict_types=1);
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
require_once(__DIR__ . '/../database/db-connection.php');
require_once(__DIR__ . '/../classes/user-class.php');
require_once(__DIR__ . '/../templates/common-tpl.php');
require_once(__DIR__ . '/../templates/service-tpl.php');

$db = getDatabase();

if (!(User::isFreelancer($db, $_SESSION['user_id']) || User::isAdmin($db, $_SESSION['user_id']))) {
    header("Location: client.php");
    exit();
}
drawHeader("index",[],["service"]);
drawNewServiceForm($db);
drawFooter();
?>
<link rel="stylesheet" href="../css/service-form.css">
<input type="hidden" id="csrf-token" value="<?= $_SESSION['csrf_token'] ?? '' ?>">
