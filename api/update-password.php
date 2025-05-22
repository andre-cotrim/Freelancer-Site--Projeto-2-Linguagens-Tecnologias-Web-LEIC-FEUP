<?php
declare(strict_types = 1);
function UpdatePassword(PDO $db, int $userId, string $newPassword, string $confirmPassword): array {
    $passwordErrors = [];

    if (strlen($newPassword) < 8) {
        $passwordErrors[] = "A password deve ter pelo menos 8 caracteres.";
    }
    if (!preg_match('/[A-Z]/', $newPassword)) {
        $passwordErrors[] = "A password deve conter pelo menos uma letra maiúscula.";
    }
    if (!preg_match('/[a-z]/', $newPassword)) {
        $passwordErrors[] = "A password deve conter pelo menos uma letra minúscula.";
    }
    if (!preg_match('/[0-9]/', $newPassword)) {
        $passwordErrors[] = "A password deve conter pelo menos um número.";
    }
    if (!preg_match('/[\W_]/', $newPassword)) {
        $passwordErrors[] = "A password deve conter pelo menos um símbolo.";
    }
    if ($newPassword !== $confirmPassword) {
        $passwordErrors[] = "As passwords não coincidem.";
    }

    if (empty($passwordErrors)) {
        $stmt = $db->prepare("UPDATE USER SET password_hash = :password_hash WHERE id = :id");
        $stmt->bindParam(':password_hash', password_hash($newPassword, PASSWORD_DEFAULT), PDO::PARAM_STR);
        $stmt->bindParam(':id', $userId, PDO::PARAM_INT);
        $stmt->execute();
    }

    return $passwordErrors;
}