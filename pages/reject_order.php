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

  // Delete the order from the database
  $stmt = $db->prepare("DELETE FROM ORDERS WHERE id = :order_id");
  $stmt->bindParam(':order_id', $data['order_id'], PDO::PARAM_INT);
  $stmt->execute();

  echo json_encode(['success' => true]);
} catch (PDOException $e) {
  echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
?>
