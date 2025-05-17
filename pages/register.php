<?php
require_once(__DIR__ . '/../templates/common-tpl.php');
require_once(__DIR__ . '/../database/db-connection.php');
require_once(__DIR__ . '/../templates/auth-tpl.php');
require_once(__DIR__ . '/../classes/register-class.php');
require_once(__DIR__ . '/../classes/user-class.php');

$db = getDatabase();
$message = "";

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

        // Password restrictions -> not working
        $passwordErrors = Register::validatePassword($register);
        
        $message = Register::validateRegisterFields($name, $username, $email, $password, $confirmPassword);

        if($message === null){
            if (Register::checkUserExists($db,$register)) {
                $message = "✖ O username ou email já estão em uso.";
            } else {
                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                User::createUser($db,$name,$username,$email,$hashedPassword);
                header("Location:../pages/login.php?success=1");
                exit();
            }
        }
    } catch (PDOException $e) {
        $message = "✖ Erro ao conectar ao banco de dados: " . htmlspecialchars($e->getMessage());
    }
}

drawHeader("index"); // scroll errado
drawRegister($message);
drawFooter();
?>