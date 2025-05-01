<?php
declare(strict_types=1);

session_start();

require_once(__DIR__ . '/../classes/messages-class.php');
require_once(__DIR__ . '/../../database/db-connection.php');
 
if (!isset($_SESSION['user_id'], $_POST['receiver_id'], $_POST['message'])) {
    http_response_code(400);
    echo 'Missing data';
    exit;
}

$userId = (int)$_SESSION['user_id'];
$receiverId = (int)$_POST['receiver_id'];
$content = trim($_POST['message']);

if ($content === '') {
    http_response_code(400);
    echo 'Empty message';
    exit;
}

$db = getDatabase();
$stmt = $db->prepare('INSERT INTO MESSAGE (sender_id, receiver_id, content, date) VALUES (?, ?, ?, ?)');
$stmt->execute([$userId, $receiverId, $content, date('Y-m-d H:i:s')]);

echo 'Message sent';
