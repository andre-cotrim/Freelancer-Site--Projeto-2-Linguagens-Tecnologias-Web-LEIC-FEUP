<?php

declare(strict_types=1);
require_once(__DIR__ . '/../classes/messages-class.php');
require_once(__DIR__ . '/../database/db-connection.php');

session_start();

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);

// Check CSRF token
if (!isset($input['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $input['csrf_token'])) {
    // Use hash_equals for timing-attack safe comparison
    echo json_encode(['success' => false, 'error' => 'Invalid CSRF token']);
    exit;
}

if (!isset($_SESSION['user_id'], $input['contact_id'])) {
    http_response_code(400);
    exit;
}

$db = getDatabase();

$userId = (int)$_SESSION['user_id'];
$contactId = (int)$input['contact_id'];

$messages = Message::getConversation($db, $userId, $contactId, 100);

echo json_encode($messages);
