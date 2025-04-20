<?php
try {
    // Conexão com o banco de dados
    $pdo = new PDO('sqlite:' . __DIR__ . '/../../database/database.db');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Obter o nome do cliente (via GET) -> por enquanto para teste, usar id dps
    $clientName = $_GET['name'] ?? '';

    // Verificar se o parâmetro "name" foi fornecido
    if (empty($clientName)) {
        die("Parâmetro 'name' não fornecido.");
    }

    $stmt = $pdo->prepare("SELECT name, username FROM USER WHERE name = :name"); //falta location e profile_pic
    $stmt->bindParam(':name', $clientName, PDO::PARAM_STR); 
    $stmt->execute();
    $client = $stmt->fetch(PDO::FETCH_ASSOC);


    if (!$client) {
        die("Cliente não encontrado.");
    }
} catch (PDOException $e) {
    die("Erro ao conectar ao banco de dados: " . htmlspecialchars($e->getMessage()));
}
?>

<!-- ta a dar um erro qq da base de dados -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Client Profile</title>
    <link rel="stylesheet" href="editclientprofile.css">
</head>
<body>
    <div class="profile-container">
        <h1>Edit Client Profile</h1>
        <form action="saveclientprofile.php?name=<?= htmlspecialchars($clientName) ?>" method="POST" enctype="multipart/form-data">
            <label for="name">Name:</label>
            <input type="text" id="name" name="name" value="<?= htmlspecialchars($client['name']) ?>" required>
            
            <label for="username">Username:</label>
            <input type="text" id="username" name="username" value="<?= htmlspecialchars($client['username']) ?>" required>

                <label for="location">Location:</label>
                <input type="text" id="location" name="location" value="<?= htmlspecialchars($client['location']) ?>">

                <label for="profile_picture">Profile Picture:</label>
                <img src="<?= htmlspecialchars($client['profile_pic']) ?>" alt="" style="width: 120px; height: 120px; border-radius: 50%; margin-bottom: 10px;">

            <input type="file" id="profile_picture" name="profile_picture" accept="image/*">

            <button type="submit" class="submit-button">Save Changes</button>
        </form>
    </div>
</body>
</html>