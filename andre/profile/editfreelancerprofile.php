<?php
try {
    // Conexão com o banco de dados
    $pdo = new PDO('sqlite:' . __DIR__ . '/../../database/database.db');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Obter o nome do freelancer (via GET) -> por enquanto para teste, usar id depois
    $freelancerName = $_GET['name'] ?? '';

    // Verificar se o parâmetro "name" foi fornecido
    if (empty($freelancerName)) {
        die("Parâmetro 'name' não fornecido.");
    }

    // Buscar os dados do freelancer
    $stmt = $pdo->prepare("SELECT name, username FROM USER WHERE name = :name"); /* bio, location, profile_pic */
    $stmt->bindParam(':name', $freelancerName, PDO::PARAM_STR);
    $stmt->execute();
    $freelancer = $stmt->fetch(PDO::FETCH_ASSOC);

    // Se o freelancer não for encontrado, interrompe a execução
    if (!$freelancer) {
        die("Freelancer não encontrado.");
    }

    // Definir valores padrão para bio, location e profile_pic, se estiverem ausentes
    $freelancer['bio'] = $freelancer['bio'] ?? 'No bio available';
    $freelancer['location'] = $freelancer['location'] ?? 'Not specified';
    $freelancer['profile_pic'] = $freelancer['profile_pic'] ?? 'default-profile.png';
} catch (PDOException $e) {
    die("Erro ao conectar ao banco de dados: " . htmlspecialchars($e->getMessage()));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Freelancer Profile</title>
    <link rel="stylesheet" href="editfreelancerprofile.css">
</head>
<body>
    <div class="profile-container">
        <h1>Edit Freelancer Profile</h1>
        <form action="savefreelancerprofile.php?name=<?= htmlspecialchars($freelancerName) ?>" method="POST" enctype="multipart/form-data">
            <label for="name">Name:</label>
            <input type="text" id="name" name="name" value="<?= htmlspecialchars($freelancer['name']) ?>" required>
            
            <label for="username">Username:</label>
            <input type="text" id="username" name="username" value="<?= htmlspecialchars($freelancer['username']) ?>" required>

            <label for="bio">Bio:</label>
            <textarea id="bio" name="bio" rows="5"><?= htmlspecialchars($freelancer['bio']) ?></textarea>

            <label for="location">Location:</label>
            <input type="text" id="location" name="location" value="<?= htmlspecialchars($freelancer['location']) ?>">

            <label for="profile_picture">Profile Picture:</label>
            <img src="<?= htmlspecialchars($freelancer['profile_pic']) ?>" alt="Profile Picture" style="width: 120px; height: 120px; border-radius: 50%; margin-bottom: 10px;">
            <input type="file" id="profile_picture" name="profile_picture" accept="image/*">

            <button type="submit" class="submit-button">Save Changes</button>
        </form>
    </div>
</body>
</html>