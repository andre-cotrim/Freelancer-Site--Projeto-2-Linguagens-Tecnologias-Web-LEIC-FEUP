<?php
declare(strict_types=1);
require_once(__DIR__ . '/../classes/messages-class.php');
require_once(__DIR__ . '/../../database/db-connection.php');

session_start();
if (!isset($_SESSION['user_id'], $_GET['contact_id'])) {
    http_response_code(400);
    exit;
}

$db = getDatabase();

$userId = (int)$_SESSION['user_id'];
$contactId = (int)$_GET['contact_id'];

$messages = Message::getConversation($db, $userId, $contactId, 100);
header('Content-Type: application/json');
echo json_encode($messages);
