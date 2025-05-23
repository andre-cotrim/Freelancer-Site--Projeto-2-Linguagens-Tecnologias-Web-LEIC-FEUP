<?php

declare(strict_types=1);

session_start();

if (!isset($_SESSION['user_id'])) {
  echo json_encode(['success' => false, 'error' => 'Not logged in']);
  exit;
}

$data = json_decode(file_get_contents('php://input'), true);

// Check CSRF token
if (!isset($data['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $data['csrf_token'])) {
    // Use hash_equals for timing-attack safe comparison
    echo json_encode(['success' => false, 'error' => 'Invalid CSRF token']);
    exit;
}

require_once(__DIR__ . '/../database/db-connection.php');
require_once(__DIR__ . '/../classes/order-class.php');
require_once(__DIR__ . '/../classes/user-class.php');
require_once(__DIR__ . '/../classes/service-class.php');
require_once(__DIR__ . '/../functions/file-handler.php');

// Check for POST method and required fields
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['orderId']) || !isset($_POST['filePath'])) {
  echo json_encode(['success' => false, 'error' => 'Invalid request']);
  exit;
}

$orderId = (int)$_POST['orderId'];
$filePath = $_POST['filePath'];

try {
  $db = getDatabase();
  // Validate permissions
  $userId = (int)$_SESSION['user_id'];
  if (!(User::isFreelancer($db, $userId) || User::isAdmin($db, $userId))) {
    echo json_encode(['success' => false, 'error' => 'Unauthorized']);
    exit;
  }

  $order = Order::getOrder($db, $orderId);
  if (!$order) {
    echo json_encode(['success' => false, 'error' => 'Order not found']);
    exit;
  }
  $service = Service::getService($db, $order->serviceId);
  if ($service->providerId !== $userId) {
    echo json_encode(['success' => false, 'error' => 'Permission denied']);
    exit;
  }

  $order->filePath = $filePath;
  $order->status = 2;
  $order->updateOrder($db);
  echo json_encode(['success' => true]);
} catch (PDOException $e) {
  echo json_encode(['success' => false, 'error' => "There was an error, please try again."]);
}
