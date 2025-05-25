<?php

declare(strict_types=1);


class Register
{
    public int $id;
    public string $name;
    public string $username;
    public string $email;
    public string $password;
    public string $confirmPassword;

    public function __construct(string $name, string $username, string $email, string $password, string $confirmPassword)
    {
        $this->name = $name;
        $this->username = $username;
        $this->email = $email;
        $this->password = $password;
        $this->confirmPassword = $confirmPassword;
    }

    public static function getRegister(PDO $db, string $name, string $username, string $email, string $password, string $confirmPassword): ?Register
    {
        return new Register($name, $username, $email, $password, $confirmPassword);
    }

    public static function validatePassword(Register $register): array
    {
        $errors = [];

        if (strlen($register->password) < 8) {
            $errors[] = "✖ Password must be at least 8 characters long.";
        }
        if (!preg_match('/[A-Z]/', $register->password)) {
            $errors[] = "✖ Password must contain at least one uppercase letter.";
        }
        if (!preg_match('/[a-z]/', $register->password)) {
            $errors[] = "✖ Password must contain at least one lowercase letter.";
        }
        if (!preg_match('/[0-9]/', $register->password)) {
            $errors[] = "✖ Password must contain at least one number.";
        }
        if (!preg_match('/[\W_]/', $register->password)) {
            $errors[] = "✖ Password must contain at least one symbol.";
        }

        return $errors;
    }

    public static function validateRegisterFields(PDO $db, string $name, string $username, string $email, string $password, string $confirmPassword, array $passwordErrors): ?string
    {
        if (empty($name) || empty($username) || empty($email) || empty($password) || empty($confirmPassword)) {
            return "✖ All fields are required.";
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return "✖ Invalid email.";
        }
        if (Register::checkUserExists($db, $username, $email)) {
            return "✖ Username or email already in use.";
        }
        if ($password !== $confirmPassword) {
            return "✖ Passwords do not match.";
        }
        if (!empty($passwordErrors)) {
            return implode("<br>", $passwordErrors);
        }
        if (strlen($name) < 3 || strlen($name) > 100) {
            return "✖ Name must be between 3 and 100 characters.";
        }
        if (strlen($username) < 3 || strlen($username) > 20) {
            return "✖ Username must be between 3 and 20 characters.";
        }
        if (strlen($email) > 254) {
            return "✖ Email must not exceed 254 characters.";
        }
        return null;
    }

    public static function checkUserExists(PDO $db, string $username, string $email): bool
    {
        $stmt = $db->prepare('SELECT COUNT(*) FROM USER WHERE username = :username OR email = :email');
        $stmt->bindParam(':username', $username);
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        return $stmt->fetchColumn() > 0;
    }
}
