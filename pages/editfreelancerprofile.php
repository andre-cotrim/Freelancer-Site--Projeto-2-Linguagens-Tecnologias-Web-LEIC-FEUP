<?php

declare(strict_types=1);
session_start();

require_once(__DIR__ . '/../templates/common-tpl.php');
require_once(__DIR__ . '/../database/db-connection.php');
require_once(__DIR__ . '/../templates/editprofile-tpl.php');

$db = getDatabase();

$userId = $_SESSION['user_id'];


if (!isset($_SESSION['user_id']) || !User::isFreelancer($db, $userId)) {
    header("Location: ../pages/login.php");
    exit();
}

    $freelancer = User::getUserById($db, $userId);

    if (!$freelancer and !User::isFreelancer($db, $userId)) {
        die("Freelancer não encontrado.");
    }

drawHeader("index",["edit-profile-freelancer"],["edit-profile"]);
?>
<body class="bg">
<?php
drawEditFreelancerProfile($freelancer);
?>
<input type="hidden" id="csrf-token" value="<?= $_SESSION['csrf_token'] ?? '' ?>">
</body>
<?php
drawFooter();
?>