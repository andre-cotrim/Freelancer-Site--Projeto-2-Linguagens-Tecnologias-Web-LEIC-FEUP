<?php
session_start();

require_once(__DIR__ . '/../templates/common-tpl.php');
require_once(__DIR__ . '/../templates/profile-tpl.php');

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

try {
    $pdo = new PDO('sqlite:' . __DIR__ . '/../database/database.db');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $id = $_SESSION['user_id'];

    $stmt = $pdo->prepare("SELECT name, username, bio, location, timezone, rating FROM USER WHERE id = :id");
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
    $freelancer = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$freelancer) {
        die("Erro: Freelancer não encontrado.");
    }
} catch (PDOException $e) {
    die("Erro ao conectar ao banco de dados: " . e->getMessage());
}

//$filename = pathinfo(__FILE__, PATHINFO_FILENAME);
drawHeader("profile");
drawFreelancerProfile($freelancer);
drawFooter();
?>
<!-- meter emojis -->
