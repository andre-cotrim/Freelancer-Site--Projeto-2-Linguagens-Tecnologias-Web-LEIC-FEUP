<?php
declare(strict_types = 1);
require_once(__DIR__ . '/../templates/common-tpl.php');
require_once(__DIR__ . '/../database/db-connection.php');
require_once(__DIR__ . '/../templates/auth-tpl.php');
require_once(__DIR__ . '/../api/get-login.php');

$pdo = getDatabase();
session_start();

$message = "";
$type = "error";

if (isset($_SESSION['register_success'])) {
    $message = "✅ Account created successfully! You can now log in.";
    $type = "success";
    unset($_SESSION['register_success']);
}

try {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        getLogin($pdo, $email, $password);
    }
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        "success" => false,
        "message" => "Internal server error."
    ]);
} 

drawHeader("index");
drawLogin($message,$type);
drawFooter();
?>
<script src="/javascript/login.js"></script>