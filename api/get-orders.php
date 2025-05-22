<?php
declare(strict_types = 1);
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
    exit;
}

if (!isset($_SESSION['user_id']) || !isset($_GET['type'])) {
  echo json_encode(['success' => false, 'error' => 'Unauthorized']);
  exit;
}

require_once(__DIR__ . '/../database/db-connection.php');
require_once(__DIR__ . '/../classes/user-class.php');
require_once(__DIR__ . '/../classes/order-class.php');

try {
  $type = $_GET['type'];
  if ($type !== 'received' && $type !== 'sent') {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid type']);
    exit;
  }

  $db = getDatabase();

  if (!(User::isFreelancer($db, $_SESSION['user_id']) || User::isAdmin($db, $_SESSION['user_id']))) {
    echo json_encode(['success' => false]);
    exit();
  }

  if ($type === 'received') {
    $orders = Order::getOrdersByProvider($db, $_SESSION['user_id']);
  } else {
    $orders = Order::getOrdersByBuyer($db, $_SESSION['user_id']);
  }
  header('Content-Type: application/json');
  echo json_encode([
    'success' => true,
    'orders' => $orders
  ]);
} catch (PDOException $e) {
  echo json_encode(['success' => false, 'error' => "There was an error, please try again."]);
  exit;
}