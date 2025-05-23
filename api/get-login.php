<?php
declare(strict_types = 1);
session_start();

function getLogin(PDO $db, string $email, string $password) {
    $stmt = $db->prepare("SELECT id, email, password_hash FROM USER WHERE email = :email");
    $stmt->bindParam(':email', $email);
    $stmt->execute();
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password_hash'])) {

        $_SESSION['user_id'] = (int)$user['id'];
        header('Content-Type: application/json');
        echo json_encode([
            "success" => true,
            "message" => "✅ Login successful!"
        ]);
        exit();
    } else {
        http_response_code(401);
        header('Content-Type: application/json');
        echo json_encode([
            "success" => false,
            "message" => "✖ Incorrect email or password."
        ]);
        exit();
    }
}
?>