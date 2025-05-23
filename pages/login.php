<?php
declare(strict_types=1);

session_start();
require_once(__DIR__ . '/../templates/common-tpl.php');
require_once(__DIR__ . '/../database/db-connection.php');
require_once(__DIR__ . '/../templates/auth-tpl.php');



$pdo = getDatabase();

$message = "";
$type = "error";
$filename = pathinfo(__FILE__, PATHINFO_FILENAME);

drawHeader($filename);
drawLogin($message, $type);
drawFooter();
?>
<input type="hidden" id="csrf-token" value="<?= $_SESSION['csrf_token'] ?? '' ?>">
<script src="/javascript/login.js" defer></script>