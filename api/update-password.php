<?php

declare(strict_types=1);
function UpdatePassword(PDO $db, int $userId, string $newPassword, string $confirmPassword): array
{
    $passwordErrors = [];

    if (strlen($newPassword) < 8) {
        $passwordErrors[] = "Password must be at least 8 characters long.";
    }
    if (!preg_match('/[A-Z]/', $newPassword)) {
        $passwordErrors[] = "Password must contain at least one uppercase letter.";
    }
    if (!preg_match('/[a-z]/', $newPassword)) {
        $passwordErrors[] = "Password must contain at least one lowercase letter.";
    }
    if (!preg_match('/[0-9]/', $newPassword)) {
        $passwordErrors[] = "Password must contain at least one number.";
    }
    if (!preg_match('/[\W_]/', $newPassword)) {
        $passwordErrors[] = "Password must contain at least one symbol.";
    }
    if ($newPassword !== $confirmPassword) {
        $passwordErrors[] = "Passwords do not match.";
    }

    if (empty($passwordErrors)) {
        $stmt = $db->prepare("UPDATE USER SET password_hash = :password_hash WHERE id = :id");
        $stmt->bindParam(':password_hash', password_hash($newPassword, PASSWORD_DEFAULT), PDO::PARAM_STR);
        $stmt->bindParam(':id', $userId, PDO::PARAM_INT);
        $stmt->execute();
    }

    return $passwordErrors;
}
