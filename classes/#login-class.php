<?php
declare(strict_types = 1);


class Login{
    public int $id;
    public string $email;
    public string $passwordHash;

    public function __construct(int $id, string $email, string $passwordHash) {
        $this->id = $id;
        $this->email = $email;
        $this->passwordHash = $passwordHash;
    }

        public static function getLogin(PDO $db, string $email, string $password): ?Login {
        $stmt = $db->prepare("SELECT id, email, password_hash FROM USER WHERE email = :email");
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password_hash'])) {
            $login = new Login((int)$user['id'], $user['email'], $user['password_hash']);
        }


        header('Content-Type: application/json');
        if ($login !== null) {
            $_SESSION['user_id'] = $login->id;
            echo json_encode([
                "success" => true,
                "message" => "✅ Login successful!"
            ]);
            exit();
        } else {
            http_response_code(401);
            echo json_encode([
                "success" => false,
                "message" => "✖ Incorrect email or password."
            ]);
        }
    }
}