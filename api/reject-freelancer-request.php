<?php
declare(strict_types = 1); 
session_start();
require_once(__DIR__ . '/../database/db-connection.php');
require_once(__DIR__ . '/../classes/freelancer-request-class.php');
require_once(__DIR__ . '/../classes/user-class.php');

if (!isset($_SESSION['user_id'])) {
  header('Location: ../pages/index.php');
  exit;
}

$db = getDatabase();

if (!User::isAdmin($db, $_SESSION['user_id'])) {
    header("Location: client.php");
    exit();
}

$data = json_decode(file_get_contents('php://input'), true);

if (!isset($data['request_id'])) {
  echo json_encode(['success' => false, 'error' => 'Invalid input']);
  exit;
}

if (FreelancerRequest::rejectRequest($db, intval($data['request_id']))) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'error' => 'Could not accept request']);
}
?>
