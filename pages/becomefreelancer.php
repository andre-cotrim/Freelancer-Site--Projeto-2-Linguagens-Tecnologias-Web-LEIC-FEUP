<?php
session_start();

require_once(__DIR__ . '/../templates/common-tpl.php');
require_once(__DIR__ . '/../templates/freelancer-request-tpl.php');

if (!isset($_SESSION['user_id'])) { 
    header("Location: ../pages/login.php");
    exit();
}
$userIsLoggedIn= true;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $pdo = new PDO('sqlite:' . __DIR__ . '/../database/database.db');
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $motivation = $_POST['motivation'];

        $id = $_SESSION['user_id'];

        $stmt = $pdo->prepare("UPDATE USER SET motivation = :motivation WHERE id = :id");
        $stmt->bindParam(':motivation', $motivation, PDO::PARAM_STR);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        header("Location: ../index.php"); // meter sucess e nao permitir enviar mais ate ser aceite
    } catch (PDOException $e) {
        die("Erro ao conectar ao banco de dados: " . htmlspecialchars($e->getMessage()));
    }
}
$message = null;
    //$filename = pathinfo(__FILE__, PATHINFO_FILENAME);
    drawHeader("auth");
    drawBecomeFreelancerForm();
    drawFooter();
?>