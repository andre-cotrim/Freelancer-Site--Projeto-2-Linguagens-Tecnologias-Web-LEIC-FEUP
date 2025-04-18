<?php
try {
    $pdo = new PDO('sqlite:/home/andrecotrim/Desktop/programação/2a2s/ltw/ltw-project-ltw05g03/database/database.db');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    //em get por enquanto
    $freelancerId = $_GET['id'] ?? 1; // Substitua "1" pelo ID padrão ou fornecido

    $stmt = $pdo->prepare("SELECT name, username FROM USER WHERE id = :id");
    $stmt->bindParam(':id', $freelancerId, PDO::PARAM_INT);
    $stmt->execute();
    $freelancer = $stmt->fetch(PDO::FETCH_ASSOC);

    //provisorio -> copiar funçao de client
    if (!$freelancer) {
        $freelancer = ['name' => 'Unknown', 'username' => 'Unknown']; 
    }
} catch (PDOException $e) {
    die("Erro ao conectar ao banco de dados: " . htmlspecialchars($e->getMessage()));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile</title>
    <link rel="stylesheet" href="freelancerprofile.css">
</head>
<body>
    <div>
        <a href="editfreelancerprofile.php" class="edit-icon">✏️</a>
        <img src="" alt="">
        <h2 id="name"><?= htmlspecialchars($freelancer['name']) ?></h2>
        <h2 id="username"><?= htmlspecialchars($freelancer['username']) ?></h2>
        <label for="bio">Bio:</label>
        <div id="bio"> </div>
        <h2 id="location">Location:</h2>
        <h2 id = "fuso">Fuso horário:</h2>
        <h2 id= "rating">Rating do Freelancer:</h2>
    </div>
</body>
</html>
<!-- meter emojis -->