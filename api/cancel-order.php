<?php

declare(strict_types=1);
session_start();

if (!isset($_SESSION['user_id'])) {
  echo json_encode(['success' => false, 'error' => 'Unauthorized']);
  exit;
}
require_once(__DIR__ . '/../database/db-connection.php');
require_once(__DIR__ . '/../classes/user-class.php');
require_once(__DIR__ . '/../classes/order-class.php');

$data = json_decode(file_get_contents('php://input'), true);

// Check CSRF token
if (!isset($data['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $data['csrf_token'])) {
    // Use hash_equals for timing-attack safe comparison
    echo json_encode(['success' => false, 'error' => 'Invalid CSRF token']);
    exit;
}

if (!isset($data['order_id'])) {
  echo json_encode(['success' => false, 'error' => 'Invalid input']);
  exit;
}

try {
  $db = getDatabase();

  $order = Order::getOrder($db, (int)$data['order_id']);

  if (!$order || $order->buyerId !== intval($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'error' => 'Permission denied']);
    exit;
  }

  Order::deleteOrder($db, (int)$data['order_id']);

  echo json_encode(['success' => true]);
} catch (PDOException $e) {
  echo json_encode(['success' => false, 'error' => "There was an error, please try again."]);
}
