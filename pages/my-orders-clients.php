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
    $orders = Order::getOrdersByBuyer($db, $_SESSION['user_id']);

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

<script src="/../javascript/my-orders-clients.js" defer></script>
<link rel="stylesheet" href="../css/my-orders-clients.css">

<form action="index.php" method="get" class="new-order-container">
    <button type="submit">New Order</button>
</form>

<main>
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
