<?php
require_once(__DIR__ . '/../templates/common-tpl.php');
session_start();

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
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile</title>
</head>
<body>
    <div class="profile-card">
        <a href="editfreelancerprofile.php" class="edit-icon">✏️</a>
        <img src="" alt="">
        <h2 id="name" class = "profile"><?= $freelancer['name'] ?></h2>
        <h2 id="username" class = "profile"><?= $freelancer['username'] ?></h2>
        <label for="bio" >Bio:</label>
        <div id="bio"><?= $freelancer['bio']  ?></div>
        <h2 id="location" class = "profile">Location: <?= $freelancer['location'] ?></h2>
        <h2 id="timezone" class = "profile">Online: <?=$freelancer['timezone'] ?></h2>
        <h2 id="rating" class = "profile">Rating: 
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
<!-- meter emojis -->

<?php
drawFooter();
?>