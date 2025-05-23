<?php

declare(strict_types=1);
require_once(__DIR__ . '/../templates/common-tpl.php');
require_once(__DIR__ . '/../database/db-connection.php');
require_once(__DIR__ . '/../templates/auth-tpl.php');
require_once(__DIR__ . '/../classes/register-class.php');
require_once(__DIR__ . '/../classes/user-class.php');

$db = getDatabase();
$message = "";
$filename = pathinfo(__FILE__, PATHINFO_FILENAME);


ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $name = trim($_POST['name']) ?? '';
        $username = trim($_POST['username']) ?? '';
        $email = trim($_POST['email']) ?? '';
        $password = $_POST['password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        $register = Register::getRegister($db, $name, $username, $email, $password, $confirmPassword);

        $passwordErrors = Register::validatePassword($register);

        $message = Register::validateRegisterFields($db, $name, $username, $email, $password, $confirmPassword, $passwordErrors);

        if ($message === null) {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            User::createUser($db, $name, $username, $email, $hashedPassword);
            $_SESSION['register_success'] = true;
            header("Location:../pages/login.php");
            exit();
        }
    } catch (PDOException $e) {
        $message = "There was an error, please try again.";
    }
}

drawHeader($filename);
drawRegister($message);
drawFooter();
?>
<input type="hidden" id="csrf-token" value="<?= $_SESSION['csrf_token'] ?? '' ?>">
