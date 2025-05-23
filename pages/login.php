<?php

declare(strict_types=1);
require_once(__DIR__ . '/../templates/common-tpl.php');
require_once(__DIR__ . '/../database/db-connection.php');
require_once(__DIR__ . '/../templates/auth-tpl.php');
require_once(__DIR__ . '/../classes/login-class.php');


$pdo = getDatabase();
session_start();

$message = "";
$type = "error";
$filename = pathinfo(__FILE__, PATHINFO_FILENAME);

if (isset($_SESSION['register_success']) && $_SERVER['REQUEST_METHOD'] === 'GET') {
    $message = "✅ Account created successfully! You can now log in.";
    $type = "success";
    unset($_SESSION['register_success']);
}

try {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $login = Login::getLogin($pdo, $email, $password);

        if ($login !== null) {
            $_SESSION['user_id'] = $login->id;
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
            header('Location: ../../index.php');
            exit();
        } else {
            $message = "✖ Email ou senha incorretos.";
        }
    }
} catch (PDOException $e) {
    $message = "There was an error, please try again.";
} catch (Exception $e) {
    $message = "There was an error, please try again.";
}

drawHeader($filename);
drawLogin($message, $type);
drawFooter();
?>
<input type="hidden" id="csrf-token" value="<?= $_SESSION['csrf_token'] ?? '' ?>">
