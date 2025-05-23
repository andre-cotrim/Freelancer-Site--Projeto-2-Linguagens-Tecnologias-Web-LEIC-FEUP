<?php
declare(strict_types = 1);


class Register{
    public int $id;
    public string $name;
    public string $username;
    public string $email;
    public string $password;
    public string $confirmPassword;

    public function __construct(string $name, string $username, string $email, string $password, string $confirmPassword) {
        $this->name = $name;
        $this->username = $username;
        $this->email = $email;
        $this->password = $password;
        $this->confirmPassword = $confirmPassword;
    }

    public static function getRegister(PDO $db, string $name, string $username, string $email, string $password, string $confirmPassword): ?Register {
        return new Register($name, $username, $email, $password, $confirmPassword);
    }

    public static function validatePassword( Register $register): array {
        $errors = [];

        if (strlen($register->password) < 8) {
            $errors[] = "✖ A password deve ter pelo menos 8 caracteres.";
        }
        if (!preg_match('/[A-Z]/', $register->password)) {
            $errors[] = "✖ A password deve conter pelo menos uma letra maiúscula.";
        }
        if (!preg_match('/[a-z]/', $register->password)) {
            $errors[] = "✖ A password deve conter pelo menos uma letra minúscula.";
        }
        if (!preg_match('/[0-9]/', $register->password)) {
            $errors[] = "✖ A password deve conter pelo menos um número.";
        }
        if (!preg_match('/[\W_]/', $register->password)) {
            $errors[] = "✖ A password deve conter pelo menos um símbolo.";
        }

        return $errors;
    }

    public static function validateRegisterFields(PDO $db, string $name, string $username, string $email, string $password, string $confirmPassword, array $passwordErrors): ?string {
    if (empty($name) || empty($username) || empty($email) || empty($password) || empty($confirmPassword)) {
        return "✖ Todos os campos são obrigatórios.";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return "✖ Email inválido.";
    }
    if ($password !== $confirmPassword) {
        return "✖ As passwords não coincidem.";
    }
    if (Register::checkUserExists($db,$username,$email)) {
        return "✖ O username ou email já estão em uso.";
    } 
    if (!empty($passwordErrors)) {
        return "✖<br>" . implode("<br>", $passwordErrors);
    }
    return null;
}

    public static function checkUserExists(PDO $db, string $username, string $email): bool {
    $stmt = $db->prepare("SELECT COUNT(*) FROM USER WHERE email = :email OR username = :username");
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':username', $username); 
    $stmt->execute();
    return $stmt->fetchColumn() > 0;
    }

    public static function createUserfromRegister(PDO $db, ?string $message, string $name, string $username, string $email, string $password): void {
        header('Content-Type: application/json');
        if ($message === null) {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            User::createUser($db, $name, $username, $email, $hashedPassword);
            echo json_encode([
                "success" => true,
                "message" => "✅ Registration successful! Redirecting to login..."
            ]);
            exit();
        } else {
            echo json_encode([
                "success" => false,
                "message" => $message
            ]);
            exit();
        }
}
}
?>