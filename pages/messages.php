<?php

declare(strict_types=1);

session_start();

require_once(__DIR__ . '/../database/db-connection.php');
require_once(__DIR__ . '/../templates/common-tpl.php');
require_once(__DIR__ . '/../templates/messages-tpl.php');

if (!isset($_SESSION['user_id'])) {
  header('Location: login.php');
  exit;
}

$filename = pathinfo(__FILE__, PATHINFO_FILENAME);

$db = getDatabase();

$userId = $_SESSION['user_id'];
$contactId = isset($_GET['contact_id']) ? (int)$_GET['contact_id'] : 0;
$orderComment = $_GET['order_comment'] ?? '';

if ($userId && $contactId && $orderComment !== '') {
  $comment = trim($orderComment);
  if ($comment !== '') {
    Message::sendMessage($db, $userId, $contactId, $comment);
  }
  $url = strtok($_SERVER['REQUEST_URI'], '?');
  header("Location: $url?contact_id=$contactId");
  exit;
}

drawHeader($filename, ['messages-handler', 'dynamic-textbar'], []);
drawMessages($db, $userId, $contactId);
?>
<input type="hidden" id="csrf-token" value="<?= $_SESSION['csrf_token'] ?? '' ?>">

<?php
drawFooter();
?>