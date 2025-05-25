<?php
declare(strict_types = 1);
require_once(__DIR__ . '/../database/db-connection.php');
session_start();
$db = getDatabase();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    $stmt = $db->prepare("SELECT id, email, password_hash FROM USER WHERE email = :email");
    $stmt->bindParam(':email', $email);
    $stmt->execute();
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password_hash'])) {
        $_SESSION['user_id'] = (int)$user['id'];
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        header('Content-Type: application/json');
        echo json_encode([
            "success" => true,
            "message" => "✅ Login successful!"
        ]);
        exit();
    } else {
        http_response_code(401);
        echo json_encode([
            "success" => false,
            "message" => "✖ Incorrect email or password."
        ]);
        exit();
    }
} else {
    http_response_code(405);
    echo json_encode([
        "success" => false,
        "message" => "Invalid Request."
    ]);
    exit();
}
?>