<?php
require_once(__DIR__ . '/../templates/common-tpl.php');
session_start();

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
    //$filename = pathinfo(__FILE__, PATHINFO_FILENAME);
    drawHeader("auth");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Become a Freelancer!</title>
</head>
<body>
    <h1>Welcome to the world of freelancing — where your skills meet freedom, and every project is a new adventure</h1>  
    <form action="freelancer.php" class="becomefreelancerform" method="POST" >
        <fieldset>
            <legend>Become a Freelancer!</legend>
    <label for="motivation">Motivation</label>
    <p>Write a short motivation text explaining why you want to become a freelancer and what you plan to do as one</p>
    <textarea id="motivation" name="motivation" rows="6" required></textarea>
    <button type="submit" class = "submit-auth">Apply!</button><!--  mudar depois -->
    </fieldset>
    </form>
</body>
</html>

<?php     
drawFooter();
?>