<?php

declare(strict_types=1);
session_start();

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit();
}
require_once(__DIR__ . '/../database/db-connection.php');
require_once(__DIR__ . '/../templates/common-tpl.php');
require_once(__DIR__ . '/../templates/freelancer-request-tpl.php');
require_once(__DIR__ . '/../classes/user-class.php');
require_once(__DIR__ . '/../classes/freelancer-request-class.php');

$db = getDatabase();
try {
  if (!User::isAdmin($db, $_SESSION['user_id'])) {
    header("Location: client.php");
    exit();
  }
  $requests = FreelancerRequest::getFreelancerRequests($db);
} catch (PDOException $e) {
  echo "There was an error, please try again.";
  exit;
}
drawHeader("index",["freelancer-requests"], ["freelancer-requests"]);
?>
<main>
  <h2  class="freelancer-title">Freelancer Requests</h2>
  <?php drawFreelancerRequests($requests); ?>
</main>

<?php
drawFooter();
?>
<input type="hidden" id="csrf-token" value="<?= $_SESSION['csrf_token'] ?? '' ?>">
