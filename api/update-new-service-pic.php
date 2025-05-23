<?php

declare(strict_types=1);
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
    exit;
}

if (!isset($_SESSION['user_id']) || !isset($_POST['current_image'])) {
    echo json_encode(['success' => false, 'message' => 'Not authenticated or current image not provided.']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);

// Check CSRF token
if (!isset($data['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $data['csrf_token'])) {
    // Use hash_equals for timing-attack safe comparison
    echo json_encode(['success' => false, 'error' => 'Invalid CSRF token']);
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

    $defaultServicePic = '../uploads/default_service_pic.jpg';

    // CASE 1: $_FILES['service_image'] is NOT set at all → set to default
    if (!isset($_FILES['service_image']) || $_FILES['service_image']['error'] === UPLOAD_ERR_NO_FILE) {
        if (!empty($_POST['current_image']) && $_POST['current_image'] !== $defaultServicePic) {
            deleteImageFile($_POST['current_image']);
        }
        echo json_encode(['success' => true, 'message' => 'Service image set to default.', 'imagePath' => $defaultServicePic]);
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
    if (!empty($_POST['current_image']) && $_POST['current_image'] !== $defaultServicePic) {
        deleteImageFile($_POST['current_image']);
    }

    $uploadResult = storeUploadedImage($_FILES['service_image']);
    if (!$uploadResult['success']) {
        echo json_encode(['success' => false, 'message' => 'No success' . $uploadResult['message']]);
        exit;
    }

    echo json_encode(['success' => true, 'message' => 'Service image updated.', 'imagePath' => $uploadResult['path']]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Server error: ' . $e->getMessage()]);
}
