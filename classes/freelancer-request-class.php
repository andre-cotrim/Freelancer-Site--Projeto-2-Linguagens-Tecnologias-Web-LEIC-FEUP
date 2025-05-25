<?php

declare(strict_types=1);

class FreelancerRequest
{
    public int $id;
    public int $user_id;
    public string $request_date;
    public string $motivation;

    // From joined USER table
    public string $name;
    public string $username;
    public string $email;

    public function __construct(
        int $id,
        int $user_id,
        string $request_date,
        string $motivation,
        string $name,
        string $username,
        string $email
    ) {
        $this->id = $id;
        $this->user_id = $user_id;
        $this->request_date = $request_date;
        $this->motivation = $motivation;
        $this->name = $name;
        $this->username = $username;
        $this->email = $email;
    }

    public static function getFreelancerRequests(PDO $db): array
    {
        $stmt = $db->prepare("
            SELECT FREELANCER_REQUEST.id AS id, FREELANCER_REQUEST.user_id, request_date,
                   name, username, email, FREELANCER_REQUEST.motivation AS motivation
            FROM FREELANCER_REQUEST
            JOIN USER ON FREELANCER_REQUEST.user_id = USER.id
        ");
        $stmt->execute();
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return array_map(function ($row) {
            return new FreelancerRequest(
                (int)$row['id'],
                (int)$row['user_id'],
                $row['request_date'],
                $row['motivation'],
                $row['name'],
                $row['username'],
                $row['email']
            );
        }, $rows);
    }

    /**
     * Static factory method to create an array of FreelancerRequest objects from DB rows.
     */
    public static function fromRows(array $rows): array
    {
        $requests = [];
        foreach ($rows as $row) {
            $requests[] = new self(
                (int)$row['id'],
                (int)$row['user_id'],
                $row['request_date'],
                $row['motivation'],
                $row['name'],
                $row['username'],
                $row['email']
            );
        }
        return $requests;
    }

    public static function acceptRequest(PDO $db, int $requestId): bool
    {
        try {
            $db->beginTransaction();

            // Get user_id from the request
            $stmt = $db->prepare("SELECT user_id FROM FREELANCER_REQUEST WHERE id = :request_id");
            $stmt->bindParam(':request_id', $requestId, PDO::PARAM_INT);
            $stmt->execute();
            $user_id = $stmt->fetchColumn();

            if (!$user_id) {
                $db->rollBack();
                return false;
            }

            // Update user type to 1
            $stmt = $db->prepare("UPDATE USER SET type = 1 WHERE id = :user_id");
            $stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
            if (!$stmt->execute()) {
                $db->rollBack();
                return false;
            }

            // Delete request
            $stmt = $db->prepare("DELETE FROM FREELANCER_REQUEST WHERE id = :request_id");
            $stmt->bindParam(':request_id', $requestId, PDO::PARAM_INT);
            if (!$stmt->execute()) {
                $db->rollBack();
                return false;
            }

            $db->commit();
            return true;
        } catch (PDOException $e) {
            $db->rollBack();
            return false;
        }
    }

    public static function rejectRequest(PDO $db, int $requestId): bool
    {
        try {
            $db->beginTransaction();

            // Obter o user_id do pedido
            $stmt = $db->prepare("SELECT user_id FROM FREELANCER_REQUEST WHERE id = :request_id");
            $stmt->bindParam(':request_id', $requestId, PDO::PARAM_INT);
            $stmt->execute();
            $user_id = $stmt->fetchColumn();

        if (!$user_id) {
            $db->rollBack();
            return false;
        }

            // Delete request
            $stmt = $db->prepare("DELETE FROM FREELANCER_REQUEST WHERE id = :request_id");
            $stmt->bindParam(':request_id', $requestId, PDO::PARAM_INT);
            if (!$stmt->execute()) {
                $db->rollBack();
                return false;
            }

            $stmt = $db->prepare("UPDATE USER SET motivation = '' WHERE id = :user_id");
            $stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
            if (!$stmt->execute()) {
                $db->rollBack();
                return false;
            }

            $db->commit();
            return true;
        } catch (PDOException $e) {
            $db->rollBack();
            return false;
        }
    }

    public static function createRequest(PDO $db, int $userId, string $motivation): bool{
    try {
        $stmt = $db->prepare("INSERT INTO FREELANCER_REQUEST (user_id, motivation) VALUES (:user_id, :motivation)");
        $stmt->bindParam(':user_id', $userId, PDO::PARAM_INT);
        $stmt->bindParam(':motivation', $motivation, PDO::PARAM_STR);
        return $stmt->execute();
    } catch (PDOException $e) {
        return false;
    }
}
    public static function hasMotivation(PDO $db, int $userId): bool{
        $stmt = $db->prepare("SELECT 1 FROM FREELANCER_REQUEST WHERE user_id = :user_id LIMIT 1");
        $stmt->bindParam(':user_id', $userId, PDO::PARAM_INT);
        $stmt->execute();
        return (bool)$stmt->fetchColumn();
    }
}
