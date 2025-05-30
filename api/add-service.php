<?php

declare(strict_types=1);
require_once(__DIR__ . '/../classes/service-class.php');
require_once(__DIR__ . '/../functions/encode.php');

/**
 * Handles form submission and service creation
 */
function sendNewServiceForm(PDO $db): bool
{
    $description = $_POST['description'] ?? null;
    if (strlen($description) > 100) {
        echo "<p>Description is too long. Maximum 100 characters allowed.</p>";
        return false;
    }
    $category = $_POST['category'] ?? null;
    $price = $_POST['price'] ?? null;
    $max_days = $_POST['max_delivery_time_days'] ?? null;
    $min_days = $_POST['min_delivery_time_days'] ?? null;
    $image_path = $_POST['image'] ?? "../uploads/default_service_pic.jpg";
    $selected_language_ids = json_decode($_POST['selected_languages'] ?? '[]', true);
    // Clean up selected languages
    foreach ($selected_language_ids as $key => $value) {
        if (empty($value)) {
            unset($selected_language_ids[$key]);
        }
    }
    $selected_language_ids = array_map('intval', $selected_language_ids);
    $service = new Service(0, $description, intval($category), "", intval($price), intval($max_days), intval($min_days), $image_path, $_SESSION['user_id'], "", $selected_language_ids, [], null, null, 0);

    if ($description && $category && $price && !empty($selected_language_ids)) {
        try {
            return $service->createService($db);
        } catch (Exception $e) {
            $db->rollBack();
            echo "<p>Failed to create service: " . encode($e->getMessage()) . "</p>";
            return false;
        }
    } else {
        echo "<p>Please fill in all required fields.</p>";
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
    echo json_encode(['success' => false, 'message' => 'Invalid CSRF token']);
    exit;
}

require_once(__DIR__ . '/../database/db-connection.php');
require_once(__DIR__ . '/../classes/user-class.php');

try {
    $db = getDatabase();
    if (!(User::isFreelancer($db, $_SESSION['user_id']) || User::isAdmin($db, $_SESSION['user_id']))) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized']);
        exit();
    }
    if (sendNewServiceForm($db)) {
        echo json_encode(['success' => true, 'redirect' => 'my-services.php']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to update service']);
    }
} catch (PDOException $e) {
    echo "<p>There was an error, please try again. </p>";
    exit;
}
