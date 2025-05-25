<?php
require_once(__DIR__ . '/../templates/common-tpl.php');
require_once(__DIR__ . '/../database/db-connection.php');
require_once(__DIR__ . '/../templates/auth-tpl.php');
require_once(__DIR__ . '/../classes/register-class.php');
require_once(__DIR__ . '/../classes/user-class.php');

$db = getDatabase();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']) ?? '';
    $username = trim($_POST['username']) ?? '';
    $email = trim($_POST['email']) ?? '';
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    $register = Register::getRegister($db, $name, $username, $email, $password, $confirmPassword);

    $passwordErrors = Register::validatePassword($register);
        
    $message = Register::validateRegisterFields($db,$name, $username, $email, $password, $confirmPassword, $passwordErrors);

    header('Content-Type: application/json');
    if ($message === null) {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            User::createUser($db, $name, $username, $email, $hashedPassword);
            echo json_encode([
                "success" => true,
                "message" => "✅ Registration successful! Redirecting to login..."
            ]);
            exit();
        } else {
            echo json_encode([
                "success" => false,
                "message" => $message
            ]);
            exit();

        }
    exit();
} else {
    echo json_encode([
        "success" => false,
        "message" => "✖ Invalid request."
    ]);
}
?>