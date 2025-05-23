<?php

declare(strict_types=1);
require_once(__DIR__ . '/../templates/common-tpl.php');
require_once(__DIR__ . '/../database/db-connection.php');
require_once(__DIR__ . '/../templates/auth-tpl.php');
require_once(__DIR__ . '/../api/get-login.php');

$pdo = getDatabase();
session_start();

$message = "";
$type = "error";
$filename = pathinfo(__FILE__, PATHINFO_FILENAME);

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        getLogin($pdo, $email, $password);

    }


drawHeader($filename);
drawLogin($message, $type);
drawFooter();
?>
<script src="/javascript/login.js"></script>
