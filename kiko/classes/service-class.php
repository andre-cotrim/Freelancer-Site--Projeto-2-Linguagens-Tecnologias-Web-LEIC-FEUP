<?php
declare(strict_types = 1);

require_once(__DIR__ . '/../classes/user-class.php');
require_once(__DIR__ . '/../classes/category-class.php');

class Service {
    public int $id;
    public string $description;
    public int $category;
    public string $categoryName;
    public float $price;
    public int $maxDeliveryTimeDays;
    public int $minDeliveryTimeDays;
    public ?string $imagePath;
    public int $providerId;
    public ?string $providerName;

    public function __construct(
        int $id, string $description, int $category, string $categoryName, float $price, int $maxDeliveryTimeDays, 
        int $minDeliveryTimeDays, ?string $imagePath, int $providerId, ?string $providerName ) 
    {
        $this->id = $id;
        $this->description = $description;
        $this->category = $category;
        $this->categoryName = $categoryName;
        $this->price = $price;
        $this->maxDeliveryTimeDays = $maxDeliveryTimeDays;
        $this->minDeliveryTimeDays = $minDeliveryTimeDays;
        $this->imagePath = $imagePath;
        $this->providerId = $providerId;
        $this->providerName = $providerName; 
    }
    

    public static function getServices(PDO $db): array {
        $stmt = $db->query('SELECT * FROM SERVICE');
        $services = array();
        
        while ($row = $stmt->fetch()) {
            $providerName = User::name($db, (int) $row['provider_id']);
            $categoryName = Category::name($db, (int)$row['category']);
            
            $services[] = new Service(
                (int) $row['id'],
                $row['description'],
                (int) $row['category'],
                $categoryName,
                (float) $row['price'],
                (int) $row['max_delivery_time_days'],
                (int) $row['min_delivery_time_days'],
                $row['image_path'],
                (int) $row['provider_id'],
                $providerName
            );
        }
    
        return $services;
    }
    
    public static function getService(PDO $db, int $id): ?Service {
        $stmt = $db->prepare('SELECT * FROM SERVICE WHERE id = ?');
        $stmt->execute([$id]);
        $row = $stmt->fetch();

        if ($row) {
            $providerName = User::name($db, (int) $row['provider_id']);
            $categoryName = Category::name($db, (int)$row['category']);

            return new Service(
                (int) $row['id'],
                $row['description'],
                (int) $row['category'],
                $categoryName,
                (float) $row['price'],
                (int) $row['max_delivery_time_days'],
                (int) $row['min_delivery_time_days'],
                $row['image_path'],
                (int) $row['provider_id'],
                $providerName
            );
        }

        return array();
    }

    public static function getFilteredServices(PDO $db, int $categoryId, ?string $text): ?array {
        $query = 'SELECT * FROM SERVICE';
    
        if ($categoryId > 0) {
            $query .= ' WHERE category = :categoryId';
        }
    
        if ($text !== null && $text !== '') {
            if ($categoryId > 0) {
                $query .= ' AND description LIKE :text';
            } else {
                $query .= ' WHERE description LIKE :text';
            }
        }
    
        $stmt = $db->prepare($query);
        if ($categoryId > 0) {
            $stmt->bindParam(':categoryId', $categoryId, PDO::PARAM_INT);
        }
    
        if ($text !== null && $text !== '') {
            $searchText = "%" . $text . "%";  
            $stmt->bindParam(':text', $searchText, PDO::PARAM_STR);
        }
    
        $stmt->execute();

        $services = [];
        while ($row = $stmt->fetch()) {
            $providerName = User::name($db, (int) $row['provider_id']);
            $categoryName = Category::name($db, (int)$row['category']);

            $services[] = new Service(
                $row['id'],
                $row['description'],
                $row['category'],
                $categoryName,
                $row['price'],
                $row['max_delivery_time_days'],
                $row['min_delivery_time_days'],
                $row['image_path'],
                $row['provider_id'],
                $providerName
            );
        }
    
        return !empty($services) ? $services : array();
    }
    
    
    public function createService(PDO $db): bool {
        $stmt = $db->prepare('
            INSERT INTO SERVICE (description, category, price, max_delivery_time_days, min_delivery_time_days, image_path, provider_id)
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ');
        
        return $stmt->execute([
            $this->description,
            $this->category,
            $this->price,
            $this->maxDeliveryTimeDays,
            $this->minDeliveryTimeDays,
            $this->imagePath,
            $this->providerId
        ]);
    }

    public function updateService(PDO $db): bool {
        $stmt = $db->prepare('
            UPDATE SERVICE 
            SET description = ?, category = ?, price = ?, max_delivery_time_days = ?, min_delivery_time_days = ?, image_path = ?, provider_id = ? 
            WHERE id = ?
        ');
        
        return $stmt->execute([
            $this->description,
            $this->category,
            $this->price,
            $this->maxDeliveryTimeDays,
            $this->minDeliveryTimeDays,
            $this->imagePath,
            $this->providerId,
            $this->id
        ]);
    }

    public static function deleteService(PDO $db, int $id): bool {
        $stmt = $db->prepare('DELETE FROM SERVICE WHERE id = ?');
        return $stmt->execute([$id]);
    }
}
