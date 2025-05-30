<?php

declare(strict_types=1);

require_once(__DIR__ . '/../classes/user-class.php');
require_once(__DIR__ . '/../classes/category-class.php');
require_once(__DIR__ . '/../classes/language-class.php');
require_once(__DIR__ . '/../classes/order-class.php');
require_once(__DIR__ . '/../classes/review-class.php');
require_once(__DIR__ . '/../functions/image-handler.php');

class Service
{
    public int $id;
    public string $description;
    public ?int $category;
    public ?string $categoryName;
    public float $price;
    public int $maxDeliveryTimeDays;
    public int $minDeliveryTimeDays;
    public ?string $imagePath;
    public int $providerId;
    public ?string $providerName;
    public array $languageIds = [];
    public array $languageNames = [];
    public ?float $avgRating;
    public ?int $reviewCount;
    public int $servicesDone = 0;

    public function __construct(
        int $id,
        string $description,
        ?int $category,
        ?string $categoryName,
        float $price,
        int $maxDeliveryTimeDays,
        int $minDeliveryTimeDays,
        ?string $imagePath,
        int $providerId,
        ?string $providerName,
        array $languageIds = [],
        array $languageNames = [],
        ?float $avgRating,
        ?int $reviewCount,
        ?int $servicesDone
    ) {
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
        $this->languageIds = $languageIds;
        $this->languageNames = $languageNames;
        $this->avgRating = $avgRating;
        $this->reviewCount = $reviewCount;
        $this->servicesDone = $servicesDone;
    }

    public static function getDescription(PDO $db, int $id): ?string
    {
        $stmt = $db->prepare('SELECT description FROM SERVICE WHERE id = ?');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ? $row['description'] : null;
    }

    public static function getServicesByProviderId(PDO $db, int $providerId): array
    {
        $stmt = $db->prepare('SELECT * FROM SERVICE WHERE provider_id = ?');
        $stmt->execute([$providerId]);
        $services = array();

        while ($row = $stmt->fetch()) {
            $providerName = User::name($db, (int) $row['provider_id']);
            $categoryName = Category::name($db, (int)$row['category']);
            $avgRating = Review::getAverageRating($db, (int) $row['id']);
            $reviewCount = count( Review::getAllForService($db, (int) $row['id']));
            $servicesDone = Order::countCompletedByService($db, (int) $row['id']);
            $languageIds = Language::getServiceLanguagesIds($db, (int) $row['id']);
            $languageNames = [];
            foreach ($languageIds as $languageId) {
                $languageNames[] = Language::name($db, $languageId);
            }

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
                $providerName,
                $languageIds,
                $languageNames,
                $avgRating,
                $reviewCount,
                $servicesDone
            );
        }

        return $services;
    }

    public static function getService(PDO $db, int $id): ?Service
    {
        $stmt = $db->prepare('SELECT * FROM SERVICE WHERE id = ?');
        $stmt->execute([$id]);
        $row = $stmt->fetch();

        if ($row) {
            $providerName = User::name($db, (int) $row['provider_id']);
            $categoryName = Category::name($db, (int)$row['category']);
            $avgRating = Review::getAverageRating($db, $id);
            $reviewCount = count(Review::getAllForService($db, $id));
            $servicesDone = Order::countCompletedByService($db, (int) $row['id']);
            $languageIds = Language::getServiceLanguagesIds($db, $id);
            $languageNames = [];
            foreach ($languageIds as $languageId) {
                $languageNames[] = Language::name($db, $languageId);
            }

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
                $providerName,
                $languageIds,
                $languageNames,
                $avgRating,
                $reviewCount,
                $servicesDone
            );
        }

        return null;
    }

    public static function getFilteredServices(
        PDO $db,
        array $categoryIds,
        array $languageIds,
        ?string $text,
        ?int $limit = null,
        ?int $offset = null,
        ?string $orderBy = 'relevancy',
        string $orderDir = 'desc',
        int $amount = 0,
        int $id = 0,
        int $providerId = 0
    ): array {
        // Start query with joins
        $query = '
            SELECT 
                s.*,
                COALESCE(AVG(r.rating), 0) AS avg_rating,
                COUNT(r.id) AS review_count,
                COUNT(DISTINCT CASE WHEN o.status = 2 THEN o.id END) AS completed_count
            FROM SERVICE s
            LEFT JOIN SERVICE_LANGUAGE sl ON s.id = sl.service_id
            LEFT JOIN REVIEWS r ON s.id = r.service_id
            LEFT JOIN ORDERS o ON s.id = o.service_id
        WHERE 1=1
        ';
    
        $params = [];
    
        // Exclude specific service ID
        if ($id > 0) {
            $query .= ' AND s.id != ?';
            $params[] = $id;
        }
    
        // Filter by provider ID
        if ($providerId > 0) {
            $query .= ' AND s.provider_id = ?';
            $params[] = $providerId;
        }
    
        // Filter by categories
        if (!empty($categoryIds)) {
            $inClause = implode(',', array_fill(0, count($categoryIds), '?'));
            $query .= " AND s.category IN ($inClause)";
            $params = array_merge($params, $categoryIds);
        }
    
        // Filter by languages
        if (!empty($languageIds)) {
            $inClause = implode(',', array_fill(0, count($languageIds), '?'));
            $query .= " AND sl.language_id IN ($inClause)";
            $params = array_merge($params, $languageIds);
        }
    
        // Filter by text
        if (!empty($text)) {
            $query .= ' AND s.description LIKE ?';
            $params[] = "%$text%";
        }
    
        $validOrderBys = ['price', 'rating', 'relevancy'];
        $validOrderDirs = ['asc', 'desc'];
    
        $orderBy = in_array($orderBy, $validOrderBys) ? $orderBy : null;
        $orderDir = in_array(strtolower($orderDir), $validOrderDirs) ? strtoupper($orderDir) : 'DESC';
    
        $query .= ' GROUP BY s.id';
    
        if ($orderBy === 'price') {
            $query .= " ORDER BY s.price $orderDir";
        } elseif ($orderBy === 'rating') {
            $query .= " ORDER BY avg_rating $orderDir";
        } elseif ($orderBy === 'relevancy') {
            // Use the formula for relevancy score
            $query .= " ORDER BY 
                (avg_rating * (1 + LOG(1 + completed_count)) * (1 + LOG(1 + review_count))) $orderDir";
        }
    
        if ($amount > 0) {
            $query .= " LIMIT ?";
            $params[] = $amount;
        } elseif ($limit !== null && $offset !== null) {
            $query .= " LIMIT ? OFFSET ?";
            $params[] = $limit;
            $params[] = $offset;
        }
    
        $stmt = $db->prepare($query);
        $stmt->execute($params);
    
        return self::arrayToServices($db, $stmt->fetchAll());
    }




    public function createService(PDO $db): bool
    {   
        if (strlen($this->description) > 100) {
            throw new InvalidArgumentException("Description is too long. Maximum 100 characters allowed.");
        }
        try {
            $db->beginTransaction();

            // Insert into SERVICE table
            $stmt = $db->prepare('
                INSERT INTO SERVICE (description, category, price, max_delivery_time_days, min_delivery_time_days, image_path, provider_id)
                VALUES (?, ?, ?, ?, ?, ?, ?)
            ');
            $success = $stmt->execute([
                $this->description,
                $this->category,
                $this->price,
                $this->maxDeliveryTimeDays,
                $this->minDeliveryTimeDays,
                $this->imagePath,
                $this->providerId
            ]);

            if (!$success) {
                $db->rollBack();
                return false;
            }

            // Get the last inserted service ID
            $serviceId = (int)$db->lastInsertId();

            // Insert into SERVICE_LANGUAGE table
            $stmtLang = $db->prepare('INSERT INTO SERVICE_LANGUAGE (service_id, language_id) VALUES (?, ?)');
            foreach ($this->languageIds as $langId) {
                if (!$stmtLang->execute([$serviceId, $langId])) {
                    $db->rollBack();
                    return false;
                }
            }

            $db->commit();
            return true;
        } catch (PDOException $e) {
            $db->rollBack();
            return false;
        }
    }

    public function updateService(PDO $db): bool
    {
        if (strlen($this->description) > 100) {
            throw new InvalidArgumentException("Description is too long. Maximum 100 characters allowed.");
        }
        try {
            $db->beginTransaction();

            // Update the SERVICE table
            $stmt = $db->prepare('
                UPDATE SERVICE 
                SET description = ?, category = ?, price = ?, max_delivery_time_days = ?, min_delivery_time_days = ?, image_path = ?, provider_id = ? 
                WHERE id = ?
            ');
            $success = $stmt->execute([
                $this->description,
                $this->category,
                $this->price,
                $this->maxDeliveryTimeDays,
                $this->minDeliveryTimeDays,
                $this->imagePath,
                $this->providerId,
                $this->id
            ]);

            if (!$success) {
                $db->rollBack();
                return false;
            }

            // Delete old SERVICE_LANGUAGE relations
            $stmtDelete = $db->prepare('DELETE FROM SERVICE_LANGUAGE WHERE service_id = ?');
            if (!$stmtDelete->execute([$this->id])) {
                $db->rollBack();
                return false;
            }

            // Insert new SERVICE_LANGUAGE relations
            $stmtLang = $db->prepare('INSERT INTO SERVICE_LANGUAGE (service_id, language_id) VALUES (?, ?)');
            foreach ($this->languageIds as $langId) {
                if (!$stmtLang->execute([$this->id, $langId])) {
                    $db->rollBack();
                    return false;
                }
            }

            $db->commit();
            return true;
        } catch (PDOException $e) {
            $db->rollBack();
            return false;
        }
    }

    public static function deleteService(PDO $db, int $id): bool
    {
        try {
            $stmt = $db->prepare('SELECT image_path FROM SERVICE WHERE id = ?');
            $stmt->execute([$id]);
            $row = $stmt->fetch();
            $imagePath = $row['image_path'];
            if ($imagePath) {
                if (!preg_match('/uploads\/default_service_pic.*/', $imagePath) && !empty($imagePath)) {
                    $result = deleteImageFile($imagePath);
                    if (!$result['success']) {
                        return false;
                    }
                }
            }

            $db->beginTransaction();

            // Delete associated SERVICE_LANGUAGE tuples first
            $stmtLang = $db->prepare('DELETE FROM SERVICE_LANGUAGE WHERE service_id = ?');
            if (!$stmtLang->execute([$id])) {
                $db->rollBack();
                return false;
            }

            // Delete the service itself
            $stmt = $db->prepare('DELETE FROM SERVICE WHERE id = ?');
            if (!$stmt->execute([$id])) {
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

    public static function getAllServices(PDO $db): array
    {
        $stmt = $db->prepare('SELECT * FROM SERVICE');
        $stmt->execute();
        $services = [];
        while ($row = $stmt->fetch()) {
            $providerName = User::name($db, (int) $row['provider_id']);
            $categoryName = Category::name($db, (int)$row['category']);
            $avgRating = Review::getAverageRating($db, (int) $row['id']);
            $reviewCount = count(Review::getAllForService($db, (int) $row['id']));
            $servicesDone = Order::countCompletedByService($db, (int) $row['id']);
            $languageIds = Language::getServiceLanguagesIds($db, (int) $row['id']);
            $languageNames = [];
            foreach ($languageIds as $languageId) {
                $languageNames[] = Language::name($db, $languageId);
            }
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
                $providerName,
                $languageIds,
                $languageNames,
                $avgRating,    
                $reviewCount,
                $servicesDone
            );
        }
        return $services;
    }

    public static function arrayToServices(PDO $db, array $servicesArray): array
    {
        $services = [];
        foreach ($servicesArray as $serviceData) {
            $providerName = User::name($db, (int) $serviceData['provider_id']);
            $categoryName = Category::name($db, (int) $serviceData['category']);
            $avgRating = Review::getAverageRating($db, (int) $serviceData['id']);
            $reviewCount = count(Review::getAllForService($db, (int) $serviceData['id']));
            $servicesDone = Order::countCompletedByService($db, (int) $serviceData['id']);
            $languageIds = Language::getServiceLanguagesIds($db, (int) $serviceData['id']);
            $languageNames = [];
            foreach ($languageIds as $languageId) {
                $languageNames[] = Language::name($db, $languageId);
            }

            $services[] = new Service(
                (int)$serviceData['id'],
                (string)$serviceData['description'],
                (int)$serviceData['category'],
                (string)($categoryName ?? ''),
                (float)$serviceData['price'],
                isset($serviceData['max_delivery_time_days']) ? (int)$serviceData['max_delivery_time_days'] : 0,
                isset($serviceData['min_delivery_time_days']) ? (int)$serviceData['min_delivery_time_days'] : 0,
                $serviceData['image_path'] ?? null,
                (int)$serviceData['provider_id'],
                (string)($providerName ?? ''),
                $languageIds,
                $languageNames,
                $avgRating,
                $reviewCount,
                $servicesDone
            );
        }
        return $services;
    }

    public static function countFilteredServices(PDO $db, array $categoryIds, array $languageIds, ?string $text): int
    {
        $query = 'SELECT COUNT(DISTINCT s.id) FROM SERVICE s
                  LEFT JOIN SERVICE_LANGUAGE sl ON s.id = sl.service_id
                  WHERE 1=1';

        $params = [];

        if (!empty($categoryIds)) {
            $inClause = implode(',', array_fill(0, count($categoryIds), '?'));
            $query .= " AND s.category IN ($inClause)";
            $params = array_merge($params, $categoryIds);
        }

        if (!empty($languageIds)) {
            $inClause = implode(',', array_fill(0, count($languageIds), '?'));
            $query .= " AND sl.language_id IN ($inClause)";
            $params = array_merge($params, $languageIds);
        }

        if (!empty($text)) {
            $query .= ' AND s.description LIKE ?';
            $params[] = "%$text%";
        }

        $stmt = $db->prepare($query);
        $stmt->execute($params);

        return (int)$stmt->fetchColumn();
    }
}
