<?php

declare(strict_types=1);
session_start();

require_once(__DIR__ . '/../templates/common-tpl.php');
require_once(__DIR__ . '/../templates/freelancer-request-tpl.php');
require_once(__DIR__ . '/../database/db-connection.php');

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$pdo = getDatabase();

if (!isset($_SESSION['user_id'])) {
    header("Location: ../pages/login.php");
    exit();
}
$id = $_SESSION['user_id'];
$alreadySet = User::hasMotivation($pdo, $id);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $motivation = $_POST['motivation'];

        User::updateMotivation($pdo, $id, $motivation);

        header("Location: ../index.php"); 
    } catch (PDOException $e) {
        die("There was an error, please try again.");
    }
}

drawHeader("index");
if ($alreadySet) {
    echo '<div class="no-results"><h1>You have already submitted your motivation to become a freelancer.</h1></div>';
} else {
    drawBecomeFreelancerForm();
}
?>
<input type="hidden" id="csrf-token" value="<?= $_SESSION['csrf_token'] ?? '' ?>">

<?php
drawFooter();
?>