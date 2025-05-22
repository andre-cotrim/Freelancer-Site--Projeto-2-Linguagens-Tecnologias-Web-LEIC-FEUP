<?php
declare(strict_types = 1);

require_once(__DIR__ . '/../classes/user-class.php');
require_once(__DIR__ . '/../classes/category-class.php');
require_once(__DIR__ . '/../classes/language-class.php');
require_once(__DIR__ . '/../functions/image-handler.php');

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
    public array $languageIds = [];
    public array $languageNames = [];

    public function __construct(
        int $id, string $description, int $category, string $categoryName, float $price, int $maxDeliveryTimeDays, 
        int $minDeliveryTimeDays, ?string $imagePath, int $providerId, ?string $providerName, array $languageIds = [], array $languageNames = []) 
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
        $this->languageIds = $languageIds;
        $this->languageNames = $languageNames;
    }

    public static function getDescription(PDO $db, int $id): ?string {
        $stmt = $db->prepare('SELECT description FROM SERVICE WHERE id = ?');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ? $row['description'] : null;
    }

    public static function getServicesByProviderId(PDO $db, int $providerId): array {
        $stmt = $db->query('SELECT * FROM SERVICE WHERE provider_id = ?');
        $stmt->execute([$providerId]);
        $services = array();
        
        while ($row = $stmt->fetch()) {
            $providerName = User::name($db, (int) $row['provider_id']);
            $categoryName = Category::name($db, (int)$row['category']);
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
                $languageNames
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
                $languageNames
            );
        }

        return array();
    }

    public static function getFilteredServices(PDO $db, int $categoryId, ?string $text, int $limit = 14, int $offset = 0): array  {
        $query = 'SELECT * FROM SERVICE';
    
        $params = [];
        if ($categoryId > 0) {
            $query .= ' WHERE category = :categoryId';
            $params[':categoryId'] = $categoryId;
        }
    
        if ($text !== null && $text !== '') {
            if ($categoryId > 0) {
                $query .= ' AND description LIKE :text';
            } else {
                $query .= ' WHERE description LIKE :text';
            }
            $params[':text'] = "%$text%";
        }

        $query .= ' LIMIT :limit OFFSET :offset';
    
        $stmt = $db->prepare($query);


        foreach ($params as $key => $value) {
            if ($key === ':categoryId') $stmt->bindValue($key, $value, PDO::PARAM_INT);
            else $stmt->bindValue($key, $value, PDO::PARAM_STR);
        }
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

        $stmt->execute();

        $services = [];

        while ($row = $stmt->fetch()) {
            $providerName = User::name($db, (int) $row['provider_id']);
            $categoryName = Category::name($db, (int)$row['category']);
            $languageIds = Language::getServiceLanguagesIds($db, (int) $row['id']);
            $languageNames = [];
            foreach ($languageIds as $languageId) {
                $languageNames[] = Language::name($db, $languageId);
            }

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
                $providerName,
                $languageIds,
                $languageNames
            );
        }
    
        return !empty($services) ? $services : array();
    }
    
    
    public function createService(PDO $db): bool {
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

    public function updateService(PDO $db): bool {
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

    public static function deleteService(PDO $db, int $id): bool {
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


public static function arrayToServices(PDO $db, array $servicesArray): array {
    $services = [];
    foreach ($servicesArray as $serviceData) {
        $providerName = User::name($db, (int) $serviceData['provider_id']);
        $categoryName = Category::name($db, (int) $serviceData['category']);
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
            $languageNames
        );
    }
    return $services;
}

    public static function countFilteredServices(PDO $db, int $categoryId, ?string $text): int {
        $query = 'SELECT COUNT(*) FROM SERVICE';
        $params = [];

        if ($categoryId > 0) {
            $query .= ' WHERE category = :categoryId';
            $params[':categoryId'] = $categoryId;
        }

        if ($text !== null && $text !== '') {
            if ($categoryId > 0) {
                $query .= ' AND description LIKE :text';
            } else {
                $query .= ' WHERE description LIKE :text';
            }
            $params[':text'] = "%$text%";
        }

        $stmt = $db->prepare($query);
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value, is_int($value) ? PDO::PARAM_INT : PDO::PARAM_STR);
        }
        $stmt->execute();
        return (int)$stmt->fetchColumn();
    }

}