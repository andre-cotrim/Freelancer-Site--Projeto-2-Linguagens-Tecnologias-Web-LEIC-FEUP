<?php

declare(strict_types=1);

session_start();

require_once(__DIR__ . '/../templates/common-tpl.php');
require_once(__DIR__ . '/../templates/review-tpl.php');

if (!isset($_GET['order_id'])) {
    echo "<p>Order not specified.</p>";
    return;
}

$db = getDatabase();

$orderId = (int) $_GET['order_id'];
$order = Order::getOrder($db, $orderId);
if (!$order) {
    echo "<p>Order not found.</p>";
    return;
}

$service = Service::getService($db, $order->serviceId);

drawHeader("review");
drawReviewForm($service, $order);
drawFooter();
?>
<input type="hidden" id="csrf-token" value="<?= $_SESSION['csrf_token'] ?? '' ?>">
