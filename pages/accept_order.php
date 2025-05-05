<?php
session_start();

if (!isset($_SESSION['user_id'])) {
  echo json_encode(['success' => false, 'error' => 'Unauthorized']);
  exit;
}

$data = json_decode(file_get_contents('php://input'), true);

if (!isset($data['order_id'])) {
  echo json_encode(['success' => false, 'error' => 'Invalid input']);
  exit;
}

try {
  $db = new PDO('sqlite:../database/database.db');
  $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

  // Set status = 1 for the order
  $stmt = $db->prepare("UPDATE ORDERS SET status = 1 WHERE id = :order_id");
  $stmt->bindParam(':order_id', $data['order_id'], PDO::PARAM_INT);
  $stmt->execute();

  echo json_encode(['success' => true]);
} catch (PDOException $e) {
  echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
?>