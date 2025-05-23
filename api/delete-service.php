<?php

declare(strict_types=1);
session_start();

if (!isset($_SESSION['user_id'])) {
  echo json_encode(['success' => false, 'error' => 'Unauthorized']);
  exit;
}

$data = json_decode(file_get_contents('php://input'), true);

// Check CSRF token
if (!isset($data['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $data['csrf_token'])) {
    // Use hash_equals for timing-attack safe comparison
    echo json_encode(['success' => false, 'error' => 'Invalid CSRF token']);
    exit;
}

if (!isset($data['id'])) {
  echo json_encode(['success' => false, 'error' => 'Invalid input']);
  exit;
}

require_once(__DIR__ . '/../database/db-connection.php');
require_once(__DIR__ . '/../classes/user-class.php');
require_once(__DIR__ . '/../classes/service-class.php');

try {
  $db = getDatabase();

  if (!(User::isFreelancer($db, $_SESSION['user_id']) || User::isAdmin($db, $_SESSION['user_id']))) {
    echo json_encode(['success' => false]);
    exit();
  }
  $service = Service::getService($db, (int)$data['id']);

  if (!$service || $service->providerId !== intval($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'error' => 'Permission denied']);
    exit;
  }

  if (Service::deleteService($db, $service->id)) {
    echo json_encode(['success' => true]);
  } else {
    echo json_encode(['success' => false, 'error' => 'Failed to delete service']);
  }
} catch (PDOException $e) {
  echo json_encode(['success' => false, 'error' => "There was an error, please try again."]);
  exit;
}
