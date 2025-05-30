<?php

declare(strict_types=1);
session_start();
header('Content-Type: application/json');
require_once(__DIR__ . '/../functions/encode.php');

/* ---------- 1.  Enforce POST and login ---------- */
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);                       // Method Not Allowed
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
    exit;
}

if (empty($_SESSION['user_id'])) {
    http_response_code(401);                       // Unauthorized
    echo json_encode(['success' => false, 'error' => 'Unauthorized']);
    exit;
}

/* ---------- 2.  Read JSON body ---------- */
$input = json_decode(file_get_contents('php://input'), true);

// Check CSRF token
if (!isset($input['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $input['csrf_token'])) {
    echo json_encode(['success' => false, 'error' => 'Invalid CSRF token']);
    exit;
}

if (empty($input['type'])) {
    http_response_code(400);                       // Bad Request
    echo json_encode(['success' => false, 'error' => 'Missing type']);
    exit;
}

$type = $input['type'];
if (!in_array($type, ['received', 'sent'], true)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Invalid type']);
    exit;
}

/* ---------- 3.  Business logic ---------- */
require_once(__DIR__ . '/../database/db-connection.php');
require_once(__DIR__ . '/../classes/user-class.php');
require_once(__DIR__ . '/../classes/order-class.php');

try {
    $db = getDatabase();

    // Only freelancers or admins may fetch orders
    if (!(User::isFreelancer($db, $_SESSION['user_id']) || User::isAdmin($db, $_SESSION['user_id']))) {
        http_response_code(403);
        echo json_encode(['success' => false, 'error' => 'Forbidden']);
        exit;
    }

    if ($type === 'received') {
        $orders = Order::getOrdersByProvider($db, $_SESSION['user_id']);
    } else { // 'sent'
        $orders = Order::getOrdersByBuyer($db, $_SESSION['user_id']);
    }

    foreach ($orders as &$order) {
        $order->buyerName = $order->buyerName !== null ? encode($order->buyerName, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') : null;
        $order->serviceDescription = $order->serviceDescription !== null ? encode($order->serviceDescription, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') : null;
        $order->languageName = $order->languageName !== null ? encode($order->languageName, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') : null;
        $order->placedDate = $order->placedDate !== null ? encode($order->placedDate, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') : null;
        $order->comment = $order->comment !== null ? encode($order->comment, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') : null;
    }

    echo json_encode(['success' => true, 'orders' => $orders]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'There was an error, please try again.']);
}
