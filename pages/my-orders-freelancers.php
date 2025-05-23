<?php

declare(strict_types=1);
session_start();

if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit();
}

require_once(__DIR__ . '/../templates/common-tpl.php');
require_once(__DIR__ . '/../templates/order-tpl.php');
require_once(__DIR__ . '/../database/db-connection.php');
require_once(__DIR__ . '/../classes/order-class.php');
require_once(__DIR__ . '/../classes/user-class.php');
require_once(__DIR__ . '/../classes/service-class.php');
require_once(__DIR__ . '/../classes/language-class.php');

$db = getDatabase();

try {
  if (!(User::isFreelancer($db, $_SESSION['user_id']) || User::isAdmin($db, $_SESSION['user_id']))) {
    header("Location: client.php");
    exit();
  }
  $orders = Order::getOrdersByProvider($db, $_SESSION['user_id']);

  $categorizedOrders = Order::categorizeOrdersByStatus($orders);

  $pendingOrders = $categorizedOrders['pending'];
  $openOrders = $categorizedOrders['open'];
  $completedOrders = $categorizedOrders['completed'];
} catch (PDOException $e) {
  echo "<p>There was an error, please try again.</p>";
  exit();
}

drawHeader('index');
?>

<script src="/../javascript/my-orders-freelancers.js" defer></script>
<link rel="stylesheet" href="../css/my-orders-freelancers.css">

<div class="toggle-switch">
  <button id="view-sent" class="toggle-btn">Sent</button>
  <button id="view-received" class="toggle-btn active">Received</button>
</div>

<main id="orders-container">

  <?php renderOrderSections(
    $pendingOrders,
    $openOrders,
    $completedOrders
  ); ?>
</main>


<?php
drawFooter();
?>
<input type="hidden" id="csrf-token" value="<?= $_SESSION['csrf_token'] ?? '' ?>">
