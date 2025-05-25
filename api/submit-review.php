<?php

declare(strict_types=1);

session_start();
require_once(__DIR__ . '/../classes/review-class.php');
require_once(__DIR__ . '/../classes/user-class.php');
require_once(__DIR__ . '/../database/db-connection.php');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../pages/orders.php');
    exit;
}

if (!isset($_POST['csrf_token'], $_SESSION['csrf_token']) ||
    !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
    http_response_code(403);
    echo "Invalid CSRF token.";
    exit;
}

$db = getDatabase();

$serviceId = (int)$_POST['service_id'];
$userId = $_SESSION['user_id'];
$orderId = (int)$_POST['order_id'];
$rating = (int)$_POST['rating'];
$comment = trim($_POST['comment']);

if (strlen($comment) > 200) {
    http_response_code(400);
    echo "Comment is too long. Maximum 200 characters allowed.";
    exit;
}

if ($rating < 1 || $rating > 5 || empty($comment)) {
    die("Invalid input.");
}

Review::create($db, $orderId, $serviceId, $userId, $rating, $comment);

$isFreelancer = User::isFreelancer($db, $userId);
if ($isFreelancer) {
    header("Location: ../pages/my-orders-freelancers.php");
} else {
    header("Location: ../pages/my-orders-clients.php");
}
exit;
