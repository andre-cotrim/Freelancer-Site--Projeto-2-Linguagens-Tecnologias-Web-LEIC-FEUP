<?php
declare(strict_types = 1);

session_start();

require_once(__DIR__ . '/../templates/common-tpl.php');
require_once(__DIR__ . '/../templates/freelancer-request-tpl.php');
require_once(__DIR__ . '/../database/db-connection.php');

$pdo = getDatabase();

if (!isset($_SESSION['user_id'])) { 
    header("Location: ../pages/login.php");
    exit();
}

$userIsLoggedIn = true;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $motivation = $_POST['motivation'];
        $id = $_SESSION['user_id'];

        User::updateMotivation($pdo, $id, $motivation);

        header("Location: ../index.php"); // meter sucess e nao permitir enviar mais ate ser aceite
    } catch (PDOException $e) {
        die("Erro ao conectar ao banco de dados: " . $e->getMessage());
    }
}
    $message = null;
    //$filename = pathinfo(__FILE__, PATHINFO_FILENAME);
    drawHeader("index");
    drawBecomeFreelancerForm(); //tirar fieldset ou form
    drawFooter();
?>