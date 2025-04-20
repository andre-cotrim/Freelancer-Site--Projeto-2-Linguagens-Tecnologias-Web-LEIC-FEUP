<?php
try {
    $pdo = new PDO('sqlite:' . __DIR__ . '/../../database/database.db');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    //em get por enquanto
    $freelancerId = $_GET['id'] ?? 1; // Substitua "1" pelo ID padrão ou fornecido

    $stmt = $pdo->prepare("SELECT name, username FROM USER WHERE id = :id");
    $stmt->bindParam(':id', $freelancerId, PDO::PARAM_INT);
    $stmt->execute();
    $freelancer = $stmt->fetch(PDO::FETCH_ASSOC);

    //para depois
        /* if (!$userId) {
            // Redireciona para a página de login se o usuário não estiver logado
            header("Location: ../login/login.php");
            exit();
        } */
   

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
    <link rel="stylesheet" href="client.css">
</head>
<body>
    <div>
    <a href="editclientprofile.php" class="edit-icon">✏️</a>
        <img src="<?= htmlspecialchars($client['profile_pic'] ?? 'default-profile.png') ?>" alt="">
        <h2 id="name"><?= htmlspecialchars($client['name']) ?></h2>
        <h2 id="username"><?= htmlspecialchars($client['username']) ?></h2>
        <h3>Bio:</h3>
        <p id="bio"><?= htmlspecialchars($client['bio'] ?? 'No bio available.') ?></p>
        <h3>Location:</h3>
        <p id="location"><?= htmlspecialchars($client['location'] ?? 'No location set.') ?></p>
        <h3>Rating:</h3>
        <p id="rating"><?= htmlspecialchars($client['rating'] ?? 'No rating available.') ?></p>
    </div>
</body>
</html>
