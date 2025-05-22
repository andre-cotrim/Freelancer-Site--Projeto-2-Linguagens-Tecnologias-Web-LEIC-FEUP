<?php
require_once(__DIR__ . '/../classes/user-class.php');

function updateFreelancerProfile(PDO $db, int $userId, string $name, string $username, string $bio, string $location): string {
    $error = "";

    // Verificar se o novo username já existe na base de dados (exceto o próprio user)
    $stmt = $db->prepare("SELECT id FROM USER WHERE username = :username AND id != :id");
    $stmt->bindParam(':username', $username, PDO::PARAM_STR);
    $stmt->bindParam(':id', $userId, PDO::PARAM_INT);
    $stmt->execute();
    $existingUser = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($existingUser) {
        $error = "Erro: O nome de usuário já está em uso. Escolha outro.";
    }

    if (empty($error)) {
        $stmt = $db->prepare("UPDATE USER SET name = :name, username = :username, bio = :bio, location = :location WHERE id = :id");
        $stmt->bindParam(':name', $name, PDO::PARAM_STR);
        $stmt->bindParam(':username', $username, PDO::PARAM_STR);
        $stmt->bindParam(':bio', $bio, PDO::PARAM_STR);
        $stmt->bindParam(':location', $location, PDO::PARAM_STR);
        $stmt->bindParam(':id', $userId, PDO::PARAM_INT);
        $stmt->execute();
    }

    return $error;
}

function updateClientProfile(PDO $db, int $userId, string $name, string $username, string $bio, string $location): string {
    $error = "";

    // Verificar se o novo username já existe na base de dados (exceto o próprio user)
    $stmt = $db->prepare("SELECT id FROM USER WHERE username = :username AND id != :id");
    $stmt->bindParam(':username', $username, PDO::PARAM_STR);
    $stmt->bindParam(':id', $userId, PDO::PARAM_INT);
    $stmt->execute();
    $existingUser = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($existingUser['id']) {
        $error[] = "Error: The username is already taken. Please choose another one.";
    }

    if (empty($error)) {
        $stmt = $db->prepare("UPDATE USER SET name = :name, username = :username, bio = :bio, location = :location WHERE id = :id");
        $stmt->bindParam(':name', $name, PDO::PARAM_STR);
        $stmt->bindParam(':username', $username, PDO::PARAM_STR);
        $stmt->bindParam(':bio', $bio, PDO::PARAM_STR);
        $stmt->bindParam(':location', $location, PDO::PARAM_STR);
        $stmt->bindParam(':id', $userId, PDO::PARAM_INT);
        $stmt->execute();
    }

    return $error;
}
?>