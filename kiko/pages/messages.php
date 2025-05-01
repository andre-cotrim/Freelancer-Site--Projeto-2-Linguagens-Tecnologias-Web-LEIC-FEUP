<?php
  declare(strict_types = 1);

  session_start();

  if (!isset($_SESSION['user_id'])) {
    header('Location: ../../andre/login/login.php');
    exit;
  }

  $filename = pathinfo(__FILE__, PATHINFO_FILENAME);

  require_once(__DIR__ . '/../../database/db-connection.php');
  require_once(__DIR__ . '/../templates/common-tpl.php');
  require_once(__DIR__ . '/../templates/messages-tpl.php');

  $db = getDatabase();

  $userId = $_SESSION['user_id'];
  $contactId = isset($_GET['contact_id']) ? (int)$_GET['contact_id'] : 0;

  drawHeader($filename);
  drawMessages($db, $userId, $contactId);
  drawFooter();
?>