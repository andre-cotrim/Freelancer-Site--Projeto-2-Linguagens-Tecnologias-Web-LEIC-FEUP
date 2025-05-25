<?php

declare(strict_types=1);

session_start();

if (!isset($_SESSION['user_id'])) {
  echo json_encode(['success' => false, 'error' => 'Not logged in']);
  exit;
}

require_once(__DIR__ . '/../classes/messages-class.php');
require_once(__DIR__ . '/../database/db-connection.php');
require_once(__DIR__ . '/../functions/file-handler.php');

// Check for POST method and required fields
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  echo json_encode(['success' => false, 'error' => 'Invalid request']);
  exit;
}

if (!isset($_SESSION['user_id'], $_POST['receiver_id'], $_POST['message'], $_FILES['file'])) {
  http_response_code(400);
  echo json_encode(['success' => false, 'error' => 'Missing data']);
  exit;
}

// Check CSRF token
if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
    echo json_encode(['success' => false, 'error' => 'Invalid CSRF token']);
    exit;
}

$userId = (int)$_SESSION['user_id'];
$receiverId = (int)$_POST['receiver_id'];
$content = trim($_POST['message']);
$file = $_FILES['file'];

if (strlen($content) > 200) {
  http_response_code(400);
  echo json_encode(['success' => false, 'error' => 'Message is too long. Maximum 200 characters allowed.']);
  exit;
}

if ($content === '' && $file['error'] === UPLOAD_ERR_NO_FILE) {
  http_response_code(400);
  echo json_encode(['success' => false, 'error' => 'Empty message']);
  exit;
}


if ($file['error'] !== UPLOAD_ERR_NO_FILE) {
  // Validate file upload
  if ($file['error'] !== UPLOAD_ERR_OK) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'File upload error']);
    exit;
  }
  // Store the uploaded document
  $result = storeUploadedDocument($file);
  if (!$result['success']) {
    echo json_encode(['success' => false, 'error' => $result['message']]);
    exit;
  }
  $filePath = $result['path']; // This is where the file was saved
  $fileName = $file['name'];
} else {
  $filePath = null;
  $fileName = null;
}

$db = getDatabase();
$stmt = $db->prepare('INSERT INTO MESSAGE (sender_id, receiver_id, content, file_path, file_name, date) VALUES (?, ?, ?, ?, ?, ?)');
$stmt->execute([$userId, $receiverId, $content, $filePath, $fileName, date('Y-m-d H:i:s')]);

echo json_encode(['success' => true, 'message' => 'Message sent successfully', 'filePath' => $filePath, 'file_name' => $fileName]);
?>