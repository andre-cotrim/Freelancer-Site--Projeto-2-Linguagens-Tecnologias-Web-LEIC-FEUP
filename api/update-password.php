<?php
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
        $user = User::getUserById($db, $userId);
        if ($user) {
            $user->passwordHash = password_hash($newPassword, PASSWORD_DEFAULT);
            $user->save($db);
        }
    }
    return $passwordErrors;
}