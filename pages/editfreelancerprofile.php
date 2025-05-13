<?php
require_once(__DIR__ . '/../templates/common-tpl.php');
require_once(__DIR__ . '/../database/db-connection.php');
session_start();

//confirmar se é freelancer
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}
$userIsLoggedIn = true;
$userIsFreelancer = true;

try {
    $pdo = getDatabase();

    $id = $_SESSION['user_id'];

    $stmt = $pdo->prepare("SELECT name, username, bio, location, profile_pic FROM USER WHERE id = :id");
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
    $freelancer = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$freelancer) {
        die("Freelancer não encontrado.");
    }
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $name = trim($_POST['name']);
        $username = trim($_POST['username']);
        $bio = trim($_POST['bio']);
        $location = trim($_POST['location']);
        $profilePic = $freelancer['profile_pic']; 

        // Verificar se o novo username já existe na base de dados
        $stmt = $pdo->prepare("SELECT id FROM USER WHERE username = :username AND id != :id");
        $stmt->bindParam(':username', $username, PDO::PARAM_STR);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        $existingUser = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($existingUser) {
            die("Erro: O nome de usuário já está em uso. Escolha outro.");
        }

        $stmt = $pdo->prepare("UPDATE USER SET name = :name, username = :username, bio = :bio, location = :location WHERE id = :id");
        $stmt->bindParam(':name', $name, PDO::PARAM_STR);
        $stmt->bindParam(':username', $username, PDO::PARAM_STR);
        $stmt->bindParam(':bio', $bio, PDO::PARAM_STR);
        $stmt->bindParam(':location', $location, PDO::PARAM_STR);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        header("Location: freelancerprofile.php"); // meter uma mensagem também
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
    <title>Edit Freelancer Profile</title>
    <link rel="stylesheet" href="editfreelancerprofile.css">
</head>
<body>
    <div class="profile-container">
        <h1>Edit Freelancer Profile</h1>
        <form action="editfreelancerprofile.php" method="POST" class = "edit-freelancer-form">
            <label for="name" class = "edit-profile">Name:</label>
            <input type="text" id="name" name="name" value="<?= $freelancer['name'] ?>" required>
            
            <label for="username" class = "edit-profile">Username:</label>
            <input type="text" id="username" name="username" value="<?= $freelancer['username'] ?>" required>

            <label for="bio" class = "edit-profile">Bio:</label>
            <textarea id="bio" name="bio" rows="5"><?= $freelancer['bio'] ?></textarea>

            <label for="location" class = "edit-profile">Location:</label>
            <input type="text" id="location" name="location" value="<?= $freelancer['location'] ?>">

            <label for="profile_picture" class = "edit-profile">Profile Picture:</label>
            <img src="<?= $freelancer['profile_pic']?>" alt="">

            <button type="submit" class="submit-button">Save Changes</button>
        </form>
    </div>
</body>
</html>
<?php
drawFooter();
?>