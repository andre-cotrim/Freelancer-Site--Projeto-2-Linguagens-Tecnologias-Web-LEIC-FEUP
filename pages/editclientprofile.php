<?php
require_once(__DIR__ . '/../templates/common-tpl.php');
require_once(__DIR__ . '/../database/db-connection.php');

session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

$userIsLoggedIn = true;
try {
    $pdo = getDatabase();
    $id = $_SESSION['user_id'];

    $stmt = $pdo->prepare("SELECT name, username, location, profile_pic FROM USER WHERE id = :id");
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
    $client = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$client) {
        die("Cliente não encontrado.");
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $name = trim($_POST['name']);
        $username = trim($_POST['username']);
        $location = trim($_POST['location']);
        //falta profilepic
    
        //nao testado
        $stmt = $pdo->prepare("SELECT id FROM USER WHERE username = :username AND id != :id");
        $stmt->bindParam(':username', $username, PDO::PARAM_STR);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        $existingUser = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($existingUser) {
            die("Erro: O nome de usuário já está em uso. Escolha outro."); // talvez fazer como message
        }
        
        // Atualizar os dados no banco de dados
        $stmt = $pdo->prepare("UPDATE USER SET name = :name, username = :username, location = :location WHERE id = :id");
        $stmt->bindParam(':name', $name, PDO::PARAM_STR);
        $stmt->bindParam(':username', $username, PDO::PARAM_STR);
        $stmt->bindParam(':location', $location, PDO::PARAM_STR);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        // Redirecionar após salvar as alterações
        header("Location: client.php");
        exit();
    }

} catch (PDOException $e) {
    die("Erro ao conectar ao banco de dados: " . htmlspecialchars($e->getMessage()));
}

//$filename = pathinfo(__FILE__, PATHINFO_FILENAME);
drawHeader("editprofile");
?>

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
        <form action="editclientprofile.php" method="POST">
            <label for="name" class = "edit-profile">Name:</label>
            <input type="text" id="name" name="name" value="<?= htmlspecialchars($client['name']) ?>" required>
            
            <label for="username" class = "edit-profile">Username:</label>
            <input type="text" id="username" name="username" value="<?= htmlspecialchars($client['username']) ?>" required>

                <label for="location" class = "edit-profile">Location:</label>
                <input type="text" id="location" name="location" value="<?= htmlspecialchars($client['location']) ?>">

                <label for="profile_picture" class = "edit-profile">Profile Picture:</label>
                <img src="<?= $client['profile_pic']?>" alt="">

            <input type="file" id="profile_picture" name="profile_picture" accept="image/*">

            <button type="submit" class="submit-button">Save Changes</button>
        </form>
    </div>
</body>
</html>

<?php
drawFooter();
?>