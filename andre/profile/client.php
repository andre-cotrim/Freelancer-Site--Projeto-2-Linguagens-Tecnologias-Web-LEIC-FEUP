<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login/login.php");
    exit();
}

try {
    $pdo = new PDO('sqlite:' . __DIR__ . '/../../database/database.db');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $userId = $_SESSION['user_id'];

    // Buscar os dados do cliente no banco de dados
    $stmt = $pdo->prepare("SELECT name, username, location, rating, profile_pic FROM USER WHERE id = :id");
    $stmt->bindParam(':id', $userId, PDO::PARAM_INT);
    $stmt->execute();
    $client = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$client) {
        die("Erro: Cliente não encontrado.");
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
    <link rel="stylesheet" href="client.css">
</head>
<body>
    <div>
    <a href="editclientprofile.php" class="edit-icon">✏️</a>
        <img src="<?= $client['profile_pic'] ?? 'default-profile.png' ?>" alt="">
        <h2 id="name"><?= $client['name'] ?></h2>
        <h2 id="username"><?=$client['username'] ?></h2>
        <h3>Location:</h3>
        <p id="location"><?= $client['location'] ?></p>
        <h3>Rating:</h3>
        <h2 id="rating">Rating: 
            <?php
            $rating = $freelancer['rating'] ?? 0;
            for ($i = 1; $i <= 5; $i++) {
                if ($i <= $rating) {
                    echo '⭐'; // Estrela preenchida
                } else {
                    echo '☆'; // Estrela vazia
                }
            }
            ?>
        </h2>
    </div>
</body>
</html>
