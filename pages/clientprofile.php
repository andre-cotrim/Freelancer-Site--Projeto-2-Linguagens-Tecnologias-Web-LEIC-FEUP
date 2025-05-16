<?php
require_once(__DIR__ . '/../templates/common-tpl.php');
require_once(__DIR__ . '/../database/db-connection.php');
require_once(__DIR__ . '/../templates/profile-tpl.php');
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}
$userIsLoggedIn = true;

try {
    $pdo = getDatabase();
    $userId = $_SESSION['user_id'];

    $stmt = $pdo->prepare("SELECT name, username, location, rating, profile_pic FROM USER WHERE id = :id");
    $stmt->bindParam(':id', $userId, PDO::PARAM_INT);
    $stmt->execute();
    $client = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$client) {
        die("Erro: Cliente não encontrado.");
    }

} catch (PDOException $e) {
    die("Erro ao conectar ao banco de dados: " . $e->getMessage());
}

drawHeader("profile");
drawClientProfile($client);
drawFooter();
?>