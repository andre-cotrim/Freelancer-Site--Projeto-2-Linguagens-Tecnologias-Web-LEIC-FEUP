<?php
session_start();

if (!isset($_SESSION['user_id'])) {
  echo json_encode(['success' => false, 'error' => 'Unauthorized']);
  exit;
}
require_once(__DIR__ . '/../database/db-connection.php');
require_once(__DIR__ . '/../classes/user-class.php');
require_once(__DIR__ . '/../classes/order-class.php');

$data = json_decode(file_get_contents('php://input'), true);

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

  $order->status = 3; // Assuming 3 is the status for canceled orders
  $order->updateOrder($db);

  echo json_encode(['success' => true]);
} catch (PDOException $e) {
  echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
?>
