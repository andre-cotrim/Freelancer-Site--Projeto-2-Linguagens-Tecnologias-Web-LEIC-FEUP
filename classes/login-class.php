<?php

declare(strict_types=1);


class Login
{
    public int $id;
    public string $email;
    public string $passwordHash;

    public function __construct(int $id, string $email, string $passwordHash)
    {
        $this->id = $id;
        $this->email = $email;
        $this->passwordHash = $passwordHash;
    }

    public static function getLogin(PDO $db, string $email, string $password): ?Login
    {
        $stmt = $db->prepare("SELECT id, email, password_hash FROM USER WHERE email = :email");
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password_hash'])) {
            return new Login((int)$user['id'], $user['email'], $user['password_hash']);
        }
        return null;
    }

    public static function processLogin(?Login $login, string $password): array
    {
        $message = "";
        $userId = null;

        if ($login === null) {
            $message = "✖ Email ou senha incorretos.";
        } elseif (empty($login->email) || empty($password)) {
            $message = "✖ Todos os campos são obrigatórios.";
        } elseif (!filter_var($login->email, FILTER_VALIDATE_EMAIL)) {
            $message = "✖ Email inválido.";
        } elseif (!password_verify($password, $login->passwordHash)) {
            $message = "✖ Email ou senha incorretos.";
        } else {
            $userId = $login->id;
        }
        return ['user_id' => $userId, 'message' => $message];
    }

    public static function isLoggedIn(): bool
    {
        return isset($_SESSION['user_id']);
    }
}
