<?php

declare(strict_types=1);

require_once(__DIR__ . '/../classes/user-class.php');
require_once(__DIR__ . '/../classes/service-class.php');
require_once(__DIR__ . '/../classes/language-class.php');
require_once(__DIR__ . '/../classes/review-class.php');

class Order
{
    public int $id;
    public int $buyerId;
    public ?string $buyerName;
    public int $serviceId;
    public ?string $serviceDescription;
    public ?string $imagePath;
    public int $serviceLanguage;
    public ?string $languageName;
    public ?string $placedDate;
    public ?string $comment;
    public int $status;
    public ?string $filePath;
    public float $negotiatedPrice;
    public bool $hasReview;
    public float $originalPrice;

    public function __construct(
        int $id,
        int $buyerId,
        ?string $buyerName,
        int $serviceId,
        ?string $serviceDescription,
        ?string $imagePath,
        int $serviceLanguage,
        ?string $languageName,
        ?string $placedDate,
        ?string $comment,
        int $status,
        ?string $filePath = null,
        float $negotiatedPrice,
        bool $hasReview = false,
        ?float $originalPrice = null
    ) {
        $this->id = $id;
        $this->buyerId = $buyerId;
        $this->buyerName = $buyerName;
        $this->serviceId = $serviceId;
        $this->serviceDescription = $serviceDescription;
        $this->imagePath = $imagePath;
        $this->serviceLanguage = $serviceLanguage;
        $this->languageName = $languageName;
        $this->placedDate = $placedDate;
        $this->comment = $comment;
        $this->status = $status;
        $this->filePath = $filePath;
        $this->negotiatedPrice = $negotiatedPrice;
        $this->hasReview = $hasReview;
        $this->originalPrice = $originalPrice;
    }

    public static function getOrders(PDO $db): array
    {
        $stmt = $db->prepare('SELECT * FROM ORDERS');
        $stmt->execute();
        
        $orders = [];

        while ($row = $stmt->fetch()) {
            $buyerName = User::name($db, (int)$row['buyer_id']);
            $service = Service::getService($db, (int)$row['service_id']);
            $languageName = Language::name($db, (int)$row['service_language']);
            $price = $service->price;

            $orders[] = new Order(
                (int)$row['id'],
                (int)$row['buyer_id'],
                $buyerName,
                (int)$row['service_id'],
                $service ? $service->description : null,
                $service ? $service->imagePath : null,
                (int)$row['service_language'],
                $languageName,
                $row['placed_date'],
                $row['comment'],
                (int)$row['status'],
                $row['file_path'] ?? null,
                (int)$row['negotiated_price'] == 0 ? $price : $row['negotiated_price'],
                Review::hasReviewForOrder($db, (int)$row['id']),
                $service ? $service->price : 0.0
            );
        }

        return $orders;
    }

    public static function getOrder(PDO $db, int $id): ?Order
    {
        $stmt = $db->prepare('SELECT * FROM ORDERS WHERE id = ?');
        $stmt->execute([$id]);
        $row = $stmt->fetch();

        if ($row) {
            $buyerName = User::name($db, (int)$row['buyer_id']);
            $service = Service::getService($db, (int)$row['service_id']);
            $languageName = Language::name($db, (int)$row['service_language']);
            $price = $service->price;

            return new Order(
                (int)$row['id'],
                (int)$row['buyer_id'],
                $buyerName,
                (int)$row['service_id'],
                $service ? $service->description : null,
                $service ? $service->imagePath : null,
                (int)$row['service_language'],
                $languageName,
                $row['placed_date'],
                $row['comment'],
                (int)$row['status'],
                $row['file_path'] ?? null,
                (int)$row['negotiated_price'] == 0 ? $price : $row['negotiated_price'],
                Review::hasReviewForOrder($db, (int)$row['id']),
                $service ? $service->price : 0.0
            );
        }

        return null;
    }

    /**
     * Retrieves all orders placed by the given buyer.
     *
     * @param PDO $db The database connection.
     * @param int $user_id The ID of the buyer.
     * @return array An array of orders.
     */
    public static function getOrdersByBuyer(PDO $db, int $user_id): array
    {
        $stmt = $db->prepare("SELECT id FROM ORDERS WHERE buyer_id = :buyer_id");
        $stmt->bindParam(':buyer_id', $user_id, PDO::PARAM_INT);
        $stmt->execute();
        $ids = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $orders = [];
        foreach ($ids as $id) {
            $order = self::getOrder($db, (int)$id['id']);
            if ($order) {
                $orders[] = $order;
            }
        }
        return $orders;
    }

    /**
     * Retrieves all orders where the given user is the service provider.
     *
     * @param PDO $db The database connection.
     * @param int $user_id The ID of the provider user.
     * @return array An array of orders.
     */
    public static function getOrdersByProvider(PDO $db, int $user_id): array
    {
        $stmt = $db->prepare("
            SELECT ORDERS.id as id FROM ORDERS 
            JOIN SERVICE ON ORDERS.service_id = SERVICE.id
            WHERE SERVICE.provider_id = :provider_id
        ");
        $stmt->bindParam(':provider_id', $user_id, PDO::PARAM_INT);
        $stmt->execute();
        $ids = $stmt->fetchAll();
        $orders = [];
        foreach ($ids as $id) {
            $order = self::getOrder($db, (int)$id['id']);
            if ($order) {
                $orders[] = $order;
            }
        }
        return $orders;
    }

    public function createOrder(PDO $db): bool
    {
        $stmt = $db->prepare('
        INSERT INTO ORDERS (buyer_id, service_id, service_language, placed_date, comment, status, file_path, negotiated_price)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)
    ');
        if (strlen($this->comment) > 100) {
            throw new InvalidArgumentException("Comment is too long. Maximum 100 characters allowed.");
        }

        $success = $stmt->execute([
            $this->buyerId,
            $this->serviceId,
            $this->serviceLanguage,
            $this->placedDate,
            $this->comment,
            $this->status,
            $this->filePath,
            $this->negotiatedPrice
        ]);

        if ($success) {
            $this->id = (int)$db->lastInsertId();  // update the object with the generated ID
        }

        return $success;
    }

    public function updateOrder(PDO $db): bool
    {
        $stmt = $db->prepare('
            UPDATE ORDERS
            SET buyer_id = ?, service_id = ?, service_language = ?, placed_date = ?, comment = ?, status = ?, file_path = ?
            WHERE id = ?
        ');
        if (strlen($this->comment) > 100) {
            throw new InvalidArgumentException("Comment is too long. Maximum 100 characters allowed.");
        }
        return $stmt->execute([
            $this->buyerId,
            $this->serviceId,
            $this->serviceLanguage,
            $this->placedDate,
            $this->comment,
            $this->status,
            $this->filePath,
            $this->id,
        ]);
    }

    public static function deleteOrder(PDO $db, int $id): bool
    {
        $stmt = $db->prepare('DELETE FROM ORDERS WHERE id = ?');
        return $stmt->execute([$id]);
    }

    /**
     * Categorizes an array of Order objects into status-based arrays.
     *
     * @param Order[] $orders Array of Order objects.
     * @return array An associative array with keys: 'pending', 'open', 'completed'
     */
    public static function categorizeOrdersByStatus(array $orders): array
    {
        $pendingOrders = [];
        $openOrders = [];
        $completedOrders = [];

        foreach ($orders as $order) {
            match ($order->status) {
                0 => $pendingOrders[] = $order,
                1 => $openOrders[] = $order,
                2 => $completedOrders[] = $order,
                default => null
            };
        }

        return [
            'pending' => $pendingOrders,
            'open' => $openOrders,
            'completed' => $completedOrders
        ];
    }

    public static function countCompletedByService(PDO $db, int $serviceId): int
    {
        $stmt = $db->prepare('SELECT COUNT(*) FROM ORDERS WHERE service_id = ? AND status = 2');
        $stmt->execute([$serviceId]);
        return (int)$stmt->fetchColumn();
    }
}
