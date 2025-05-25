<?php

declare(strict_types=1);

class Review
{
    public int $id;
    public int $order_id;
    public int $service_id;
    public int $user_id;
    public int $rating;
    public string $comment;
    public string $created_at;

    public function __construct(array $data)
    {
        $this->id = $data['id'] ?? 0;
        $this->order_id = $data['order_id'];
        $this->service_id = $data['service_id'];
        $this->user_id = $data['user_id'];
        $this->rating = $data['rating'];
        $this->comment = $data['comment'];
        $this->created_at = $data['created_at'];
    }

    // Get review by order ID
    public static function getReviewByOrder(PDO $db, int $order_id): ?Review
    {
        $stmt = $db->prepare("SELECT * FROM reviews WHERE order_id = :order_id LIMIT 1");
        $stmt->execute([':order_id' => $order_id]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);
        return $data ? new Review($data) : null;
    }

    // Check if order is reviewed
    public static function hasReviewForOrder(PDO $db, int $order_id): bool
    {
        $stmt = $db->prepare("SELECT 1 FROM reviews WHERE order_id = :order_id LIMIT 1");
        $stmt->execute([':order_id' => $order_id]);
        return (bool) $stmt->fetchColumn();
    }

    // Existing methods updated to include order_id in create
    public static function create(PDO $db, int $order_id, int $service_id, int $user_id, int $rating, string $comment): bool
    {   
        if (strlen($comment) > 200) {
            throw new InvalidArgumentException("Comment is too long. Maximum 200 characters allowed.");
        }
        $stmt = $db->prepare("
            INSERT INTO reviews (order_id, service_id, user_id, rating, comment)
            VALUES (:order_id, :service_id, :user_id, :rating, :comment)
        ");
        return $stmt->execute([
            ':order_id' => $order_id,
            ':service_id' => $service_id,
            ':user_id' => $user_id,
            ':rating' => $rating,
            ':comment' => $comment
        ]);
    }

    public static function delete(PDO $db, int $id): bool
    {
        $stmt = $db->prepare("DELETE FROM reviews WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }

    public static function getAverageRating(PDO $db, int $service_id): float
    {
        $stmt = $db->prepare("SELECT AVG(rating) AS avg_rating FROM reviews WHERE service_id = :service_id");
        $stmt->execute([':service_id' => $service_id]);
        $result = $stmt->fetch();
        return $result && $result['avg_rating'] !== null ? round((float)$result['avg_rating'], 2) : 0.0;
    }

    public static function getAllForService(PDO $db, int $service_id): array
    {
        $stmt = $db->prepare("SELECT * FROM reviews WHERE service_id = :service_id ORDER BY created_at DESC");
        $stmt->execute([':service_id' => $service_id]);
        $rows = $stmt->fetchAll();
        return array_map(fn($row) => new Review($row), $rows);
    }
}
