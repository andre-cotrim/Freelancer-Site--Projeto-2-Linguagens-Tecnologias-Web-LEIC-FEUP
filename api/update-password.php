<?php

declare(strict_types=1);
session_start();
require_once(__DIR__ . '/../database/db-connection.php');

$db = getDatabase();
$userId = $_SESSION['user_id'] ?? null;


if (!$userId) {
    header('Content-Type: application/json');
    echo json_encode([
        "success" => false,
        "errors" => ["User not authenticated."]
    ]);
    exit();
}

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['new_password']) && isset($_POST['confirm_new_password'])) {
    
         if (!isset($_SESSION['csrf_token']) ||!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        header('Content-Type: application/json');
        echo json_encode([
            "success" => false,
            "errors" => ["Invalid CSRF token."]
        ]);
        exit();
    }
    
        $newPassword = $_POST['new_password'];
        $confirmPassword = $_POST['confirm_new_password'];

    $passwordErrors = [];

    if ($newPassword !== $confirmPassword) {
        $passwordErrors[] = "Passwords do not match.";
    }
    if (strlen($newPassword) < 8) {
        $passwordErrors[] = "Password must be at least 8 characters long.";
    }
    if (!preg_match('/[A-Z]/', $newPassword)) {
        $passwordErrors[] = "Password must contain at least one uppercase letter.";
    }
    if (!preg_match('/[a-z]/', $newPassword)) {
        $passwordErrors[] = "Password must contain at least one lowercase letter.";
    }
    if (!preg_match('/[0-9]/', $newPassword)) {
        $passwordErrors[] = "Password must contain at least one number.";
    }
    if (!preg_match('/[\W_]/', $newPassword)) {
        $passwordErrors[] = "Password must contain at least one symbol.";
    }

    if (empty($passwordErrors)) {
        $stmt = $db->prepare("UPDATE USER SET password_hash = :password_hash WHERE id = :id");
        $stmt->bindParam(':password_hash', password_hash($newPassword, PASSWORD_DEFAULT), PDO::PARAM_STR);
        $stmt->bindParam(':id', $userId, PDO::PARAM_INT);
        $stmt->execute();

        header('Content-Type: application/json');
        echo json_encode([
        "success" => true,
        "message" => "Password updated successfully."
        ]);
        exit();
    }

    if (!empty($passwordErrors)) {
        header('Content-Type: application/json');
        echo json_encode([
            "success" => false,
            "errors" => $passwordErrors
        ]);
        exit();
    }

} 
?>