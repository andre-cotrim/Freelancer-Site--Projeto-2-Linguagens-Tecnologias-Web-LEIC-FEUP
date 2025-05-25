<?php

declare(strict_types=1);

session_start();

require_once(__DIR__ . '/../classes/order-class.php');
require_once(__DIR__ . '/../templates/common-tpl.php');
require_once(__DIR__ . '/../templates/review-tpl.php');

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$userId = $_SESSION['user_id'];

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

$isReviewed = Review::hasReviewForOrder($db, $order->id);

if ($userId !== $order->buyerId || $order->status !== 2 || $isReviewed) {
    header("Location: index.php");
    exit();
}

$service = Service::getService($db, $order->serviceId);

drawHeader("review", [], ['review']);
drawReviewForm($service, $order);
?>
<input type="hidden" id="csrf-token" value="<?= $_SESSION['csrf_token'] ?? '' ?>">

<?php
drawFooter();
?>