<?php

declare(strict_types=1);
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
    exit;
}

if (!isset($_SESSION['user_id']) || !isset($_POST['service_id'])) {
    echo json_encode(['success' => false, 'message' => 'Not authenticated or service ID not provided.']);
    exit;
}

// Check CSRF token
if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
    // Use hash_equals for timing-attack safe comparison
    $messageString  = 'Invalid CSRF token:' . $_POST['csrf_token'];
    echo json_encode(['success' => false, 'message' => $messageString]);
    exit;
}

require_once(__DIR__ . '/../database/db-connection.php');
require_once(__DIR__ . '/../classes/user-class.php');
require_once(__DIR__ . '/../classes/service-class.php');
require_once(__DIR__ . '/../functions/image-handler.php');

header('Content-Type: application/json');

try {
    $db = getDatabase();
    $user = User::getUserById($db, $_SESSION['user_id']);
    if (!$user || !($user->isAFreelancer() || $user->isAnAdmin())) {
        echo json_encode(['success' => false, 'message' => 'User not found.']);
        exit;
    }

    $service = Service::getService($db, intval($_POST['service_id']));

    if (!$service || $service->providerId !== $user->id) {
        echo json_encode(['success' => false, 'message' => 'Not your service!']);
        exit;
    }

    $defaultServicePic = '../uploads/default_service_pic.jpg';

    // CASE 1: $_FILES['service_image'] is NOT set at all → set to default
    if (!isset($_FILES['service_image']) || $_FILES['service_image']['error'] === UPLOAD_ERR_NO_FILE) {
        if (!empty($service->imagePath) && $service->imagePath !== $defaultServicePic) {
            deleteImageFile($service->imagePath);
        }
        $service->imagePath = $defaultServicePic;
        if (!$service->updateService($db)) {
            echo json_encode(['success' => false, 'message' => 'Failed to update to default service image.']);
            exit;
        }
        echo json_encode(['success' => true, 'message' => 'Service image set to default.', 'imagePath' => $service->imagePath]);
        exit;
    }

    // CASE 2: $_FILES['service_image'] is set
    $fileError = $_FILES['service_image']['error'];

    // If there is an error (other than UPLOAD_ERR_NO_FILE), fail immediately
    if ($fileError !== UPLOAD_ERR_OK) {
        echo json_encode(['success' => false, 'message' => 'Upload error code: ' . $fileError]);
        exit;
    }

    // CASE 3: File is set and no error → upload new image
    if (!empty($service->imagePath) && $service->imagePath !== $defaultServicePic) {
        deleteImageFile($service->imagePath);
    }

    $uploadResult = storeUploadedImage($_FILES['service_image']);
    if (!$uploadResult['success']) {
        echo json_encode(['success' => false, 'message' => 'No success' . $uploadResult['message']]);
        exit;
    }

    $service->imagePath = $uploadResult['path'];
    if (!$service->updateService($db)) {
        deleteImageFile($uploadResult['path']);
        echo json_encode(['success' => false, 'message' => 'Failed to update user service image.']);
        exit;
    }

    echo json_encode(['success' => true, 'message' => 'Service image updated.', 'imagePath' => $service->imagePath]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Server error: ' . $e->getMessage()]);
}
