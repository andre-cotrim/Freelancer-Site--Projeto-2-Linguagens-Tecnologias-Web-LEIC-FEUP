<?php
require_once(__DIR__ . '/../classes/user-class.php');
require_once(__DIR__ . '/../functions/image-handler.php');

function updateFreelancerProfile(PDO $db, int $userId, string $name, string $username, string $bio, string $location, string $profilePicture): array {
    $error = [];

    // Verificar se o novo username já existe na base de dados (exceto o próprio user)
    $stmt = $db->prepare("SELECT id FROM USER WHERE username = :username AND id != :id");
    $stmt->bindParam(':username', $username, PDO::PARAM_STR);
    $stmt->bindParam(':id', $userId, PDO::PARAM_INT);
    $stmt->execute();
    $existingUser = $stmt->fetch(PDO::FETCH_ASSOC);

    $stmt = $db->prepare("SELECT profile_pic FROM USER WHERE id = :id");
    $stmt->bindParam(':id', $userId, PDO::PARAM_INT);
    $stmt->execute();
    $existingUser = $stmt->fetch(PDO::FETCH_ASSOC);
    deleteImageFile($existingUser['profile_pic'], '');

    if ($existingUser['id']) {
        $error[] = "Erro: O nome de usuário já está em uso. Escolha outro.";
    }

    if (empty($error)) {
        $stmt = $db->prepare("UPDATE USER SET name = :name, username = :username, bio = :bio, location = :location, profile_pic = :profile_pic WHERE id = :id");
        $stmt->bindParam(':name', $name, PDO::PARAM_STR);
        $stmt->bindParam(':username', $username, PDO::PARAM_STR);
        $stmt->bindParam(':bio', $bio, PDO::PARAM_STR);
        $stmt->bindParam(':location', $location, PDO::PARAM_STR);
        $stmt->bindParam(':id', $userId, PDO::PARAM_INT);
        $stmt->bindParam(':profile_pic', $profilePicture, PDO::PARAM_STR);
        $stmt->execute();
    }

    return $error;
}

function updateClientProfile(PDO $db, int $userId, string $name, string $username, string $bio, string $location, $profilePicture): string {
    $error ="";
    // Verificar se o novo username já existe na base de dados (exceto o próprio user)
    $stmt = $db->prepare("SELECT id, profile_pic FROM USER WHERE username = :username AND id != :id");
    $stmt->bindParam(':username', $username, PDO::PARAM_STR);
    $stmt->bindParam(':id', $userId, PDO::PARAM_INT);
    $stmt->execute();
    $existingUser = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($existingUser) {
        $error = "Error: The username is already taken. Please choose another one.";
    }

    //testar
    $stmt = $db->prepare("SELECT profile_pic FROM USER WHERE id = :id");
    $stmt->bindParam(':id', $userId, PDO::PARAM_INT);
    $stmt->execute();
    $currentUser = $stmt->fetch(PDO::FETCH_ASSOC);
    deleteImageFile($currentUser['profile_pic'], '');

    if (empty($error)) {
        $stmt = $db->prepare("UPDATE USER SET name = :name, username = :username, bio = :bio, location = :location, profile_pic = :profile_pic WHERE id = :id");
        $stmt->bindParam(':name', $name, PDO::PARAM_STR);
        $stmt->bindParam(':username', $username, PDO::PARAM_STR);
        $stmt->bindParam(':bio', $bio, PDO::PARAM_STR);
        $stmt->bindParam(':location', $location, PDO::PARAM_STR);
        $stmt->bindParam(':id', $userId, PDO::PARAM_INT);
        $stmt->bindParam(':profile_pic', $profilePicture, PDO::PARAM_STR);
        $stmt->execute();
    }

    return $error;
}
?>