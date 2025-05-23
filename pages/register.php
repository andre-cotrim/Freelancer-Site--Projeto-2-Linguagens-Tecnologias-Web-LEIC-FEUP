<?php
declare(strict_types=1);
session_start();

require_once(__DIR__ . '/../templates/common-tpl.php');
require_once(__DIR__ . '/../database/db-connection.php');
require_once(__DIR__ . '/../templates/auth-tpl.php');
require_once(__DIR__ . '/../classes/register-class.php');
require_once(__DIR__ . '/../classes/user-class.php');

$db = getDatabase();
$message = "";
$filename = pathinfo(__FILE__, PATHINFO_FILENAME);


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']) ?? '';
    $username = trim($_POST['username']) ?? '';
    $email = trim($_POST['email']) ?? '';
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    $register = Register::getRegister($db, $name, $username, $email, $password, $confirmPassword);

    $passwordErrors = Register::validatePassword($register);
        
    $message = Register::validateRegisterFields($db,$name, $username, $email, $password, $confirmPassword, $passwordErrors);

    Register::createUserfromRegister($db, $message, $name, $username, $email, $password);
    exit();
}

drawHeader("index"); 
drawRegister();
drawFooter();
?>
<script src="/javascript/register.js"></script>
<input type="hidden" id="csrf-token" value="<?= $_SESSION['csrf_token'] ?? '' ?>">
