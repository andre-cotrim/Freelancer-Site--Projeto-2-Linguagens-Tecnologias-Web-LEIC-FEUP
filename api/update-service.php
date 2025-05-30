<?php

declare(strict_types=1);
require_once(__DIR__ . '/../database/db-connection.php');
require_once(__DIR__ . '/../classes/user-class.php');
require_once(__DIR__ . '/../classes/service-class.php');
require_once(__DIR__ . '/../functions/encode.php');
/**
 * Updates a service in the database
 * 
 * @param PDO $db Database connection
 * @return bool True on success, false on failure
 */
function updateService(PDO $db): bool
{
    $serviceId = isset($_POST['service_id']) ? (int)$_POST['service_id'] : null;
    $userId = isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : null;
    if (!$serviceId) {
        echo json_encode(['success' => false, 'message' => 'Invalid service ID: ' . encode(strval($serviceId))]);
        exit();
    }
    $service = Service::getService($db, $serviceId);
    if (!$service || $service->providerId !== $userId) {
        echo json_encode(['success' => false, 'message' => 'Service not found or unauthorized']);
        exit();
    }

    $description = $_POST['description'] ?? null;
    $category = $_POST['category'] ?? null;
    $price = $_POST['price'] ?? null;
    $max_days = $_POST['max_delivery_time_days'] ?? null;
    $min_days = $_POST['min_delivery_time_days'] ?? null;
    if (strlen($description) > 100) {
        echo json_encode(['success' => false, 'message' => 'Description is too long. Maximum 100 characters allowed.']);
        exit();
    }
    $selected_language_ids = json_decode($_POST['selected_languages'] ?? '[]', true);
    // Clean up selected languages
    foreach ($selected_language_ids as $key => $value) {
        if (empty($value)) {
            unset($selected_language_ids[$key]);
        }
    }
    $selected_language_ids = array_map('intval', $selected_language_ids);

    if (!$description || !$category || !$price || empty($selected_language_ids)) {
        echo json_encode(['success' => false, 'message' => 'Please fill in all required fields']);
        exit();
    }
    $service->description = $description;
    $service->category = intval($category);
    $service->price = intval($price);
    $service->maxDeliveryTimeDays = intval($max_days);
    $service->minDeliveryTimeDays = intval($min_days);
    $service->languageIds = $selected_language_ids;
    try {
        return $service->updateService($db);
    } catch (Exception $e) {
        $db->rollBack();
        return false;
    }
}

session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

// Check CSRF token
if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
    echo json_encode(['success' => false, 'error' => 'Invalid CSRF token']);
    exit;
}

try {
    $db = getDatabase();

    if (!(User::isFreelancer($db, $_SESSION['user_id']) || User::isAdmin($db, $_SESSION['user_id']))) {
        echo json_encode(['success' => false]);
        exit();
    }


    if (updateService($db)) {
        echo json_encode(['success' => true, 'redirect' => 'my-services.php']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to update service']);
    }
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => "There was an error, please try again."]);
}
