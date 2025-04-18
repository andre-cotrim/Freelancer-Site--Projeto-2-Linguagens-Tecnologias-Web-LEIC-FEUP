<?php
session_start(); 

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Conexão com o banco de dados
        $pdo = new PDO('sqlite:' . __DIR__ . '/../../database/database.db');
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // nao sei se esta a funcionar
        $userId = $_SESSION['user_id'] ?? null;

        if (!$userId) {
            header("Location: ../login/login.php");
            exit();
        }

        $motivation = trim($_POST['motivation']);

        $stmt = $pdo->prepare("UPDATE USER SET motivation = :motivation WHERE id = :id");
        $stmt->bindParam(':motivation', $motivation);
        $stmt->bindParam(':id', $userId, PDO::PARAM_INT);
        $stmt->execute();

        //provisorio
        header("Location: freelancer.php?success=1");
        exit();
    } catch (PDOException $e) {
        die("Erro ao conectar ao banco de dados: " . htmlspecialchars($e->getMessage()));
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Become a Freelancer!</title>
    <link rel="stylesheet" href="freelancer.css">
</head>
<body>
    <h1>Welcome to the world of freelancing — where your skills meet freedom, and every project is a new adventure</h1>  
    <form action="freelancer.php" method="POST">
        <fieldset>
            <legend>Become a Freelancer!</legend>
    <label for="motivation">Motivation</label>
    <p>Write a short motivation text explaining why you want to become a freelancer and what you plan to do as one</p>
    <textarea id="motivation" name="motivation" rows="6" required></textarea>
    <button type="submit">Apply!</button>
    </form>
</body>
</html>

<!-- tenho que editar tendo em conta a nova base de dados pa pedir mais coisas  e acabar php aqui-->