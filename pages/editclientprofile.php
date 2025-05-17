<?php
require_once(__DIR__ . '/../templates/common-tpl.php');
require_once(__DIR__ . '/../database/db-connection.php');

session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

$userIsLoggedIn = true;
$passwordErrors = [];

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

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['new_password']) && isset($_POST['confirm_new_password'])) {
        $new_password = $_POST['new_password'] ?? '';
        $confirm_new_password = $_POST['confirm_new_password'] ?? '';

        // Restrições de password
        if (strlen($new_password) < 8) {
            $passwordErrors[] = "A password deve ter pelo menos 8 caracteres.";
        }
        if (!preg_match('/[A-Z]/', $new_password)) {
            $passwordErrors[] = "A password deve conter pelo menos uma letra maiúscula.";
        }
        if (!preg_match('/[a-z]/', $new_password)) {
            $passwordErrors[] = "A password deve conter pelo menos uma letra minúscula.";
        }
        if (!preg_match('/[0-9]/', $new_password)) {
            $passwordErrors[] = "A password deve conter pelo menos um número.";
        }
        if (!preg_match('/[\W_]/', $new_password)) {
            $passwordErrors[] = "A password deve conter pelo menos um símbolo.";
        }
        if ($new_password !== $confirm_new_password) {
            $passwordErrors[] = "As passwords não coincidem.";
        }

        if (empty($passwordErrors)) {
            $hashedPassword = password_hash($new_password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("UPDATE USER SET password = :password WHERE id = :id");
            $stmt->bindParam(':password', $hashedPassword, PDO::PARAM_STR);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();

            header("Location: editclientprofile.php?success=password");
            exit();
        } else {
            echo "<script>window.onload = function() { openPasswordModal(); }</script>";
        }
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_POST['new_password']) && !isset($_POST['confirm_new_password'])) {
        $name = trim($_POST['name']);
        $username = trim($_POST['username']);
        $location = trim($_POST['location']);
        //falta profilepic

        $stmt = $pdo->prepare("SELECT id FROM USER WHERE username = :username AND id != :id");
        $stmt->bindParam(':username', $username, PDO::PARAM_STR);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        $existingUser = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($existingUser) {
            die("Erro: O nome de usuário já está em uso. Escolha outro.");
        }

        $stmt = $pdo->prepare("UPDATE USER SET name = :name, username = :username, location = :location WHERE id = :id");
        $stmt->bindParam(':name', $name, PDO::PARAM_STR);
        $stmt->bindParam(':username', $username, PDO::PARAM_STR);
        $stmt->bindParam(':location', $location, PDO::PARAM_STR);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        header("Location: client.php");
        exit();
    }

} catch (PDOException $e) {
    die("Erro ao conectar ao banco de dados: " . htmlspecialchars($e->getMessage()));
}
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
            <label for="name" class="edit-profile">Name:</label>
            <input type="text" id="name" name="name" value="<?= htmlspecialchars($client['name']) ?>" required>
            
            <label for="username" class="edit-profile">Username:</label>
            <input type="text" id="username" name="username" value="<?= htmlspecialchars($client['username']) ?>" required>

            <label for="location" class="edit-profile">Location:</label>
            <input type="text" id="location" name="location" value="<?= htmlspecialchars($client['location']) ?>">

            <button type="button" class="edit-password-btn" onclick="openPasswordModal()">Editar Password</button>
            <button type="submit" class="submit-button">Save Changes</button>
        </form>

        <div>
          <label for="profile_picture">Profile Picture:</label><br>
          <img id="profilePicturePreview" src="<?= htmlspecialchars($client['profile_pic']) ?>" alt="Profile Picture" style="max-width: 150px; display: block; margin-bottom: 0.5rem;">
          <input type="file" id="profile_picture" name="profile_picture" accept="image/*">
          <div id="uploadMessage" style="color: red; margin-top: 0.5rem;"></div>
          <button type="button" id="deleteProfilePicBtn" class="delete-button">Delete Profile Picture</button>
        </div>

        <!-- Modal para editar password -->
        <div id="passwordModal" class="modal">
            <div class="modal-content">
                <span class="close" onclick="closePasswordModal()">&times;</span>
                <h2>Editar Password</h2>
                <?php if (!empty($passwordErrors)): ?>
                    <div class="password-errors" style="color: red; margin-bottom: 1rem;">
                        <?php foreach ($passwordErrors as $error): ?>
                            <div><?= htmlspecialchars($error) ?></div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
                <form action="editclientprofile.php" method="POST">
                    <label for="new_password">Nova Password:</label>
                    <input type="password" id="new_password" name="new_password" minlength="8" required>
                    <label for="confirm_new_password">Confirmar Nova Password:</label>
                    <input type="password" id="confirm_new_password" name="confirm_new_password" minlength="8" required>
                    <button type="submit" class="submit-button">Guardar Password</button>
                    <button type="button" class="cancel-btn" onclick="closePasswordModal()">Cancelar</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>

<?php
drawFooter();
?>

<script>
function openPasswordModal() {
    document.getElementById('passwordModal').style.display = 'flex';
}
function closePasswordModal() {
    document.getElementById('passwordModal').style.display = 'none';
}
window.onclick = function(event) {
    const modal = document.getElementById('passwordModal');
    if (event.target === modal) {
        closePasswordModal();
    }
}
</script>

<script src="../javascript/update-profile-pic.js"></script>