<?php

declare(strict_types=1);
session_start();

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Not authenticated']);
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
require_once(__DIR__ . '/../functions/image-handler.php');

header('Content-Type: application/json');

try {
    $db = getDatabase();
    $user = User::getUserById($db, $_SESSION['user_id']);
    if (!$user) {
        echo json_encode(['success' => false, 'message' => 'User not found.']);
        exit;
    }

    $defaultProfilePic = '../uploads/default_profile_pic.jpg';

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
        exit;
    }

    // CASE 1: $_FILES['profile_image'] is NOT set at all → set to default
    if (!isset($_FILES['profile_image']) || $_FILES['profile_image']['error'] === UPLOAD_ERR_NO_FILE) {
        if (!empty($user->profilePic) && $user->profilePic !== $defaultProfilePic) {
            deleteImageFile($user->profilePic);
        }
        $user->profilePic = $defaultProfilePic;
        if (!$user->save($db)) {
            echo json_encode(['success' => false, 'message' => 'Failed to update to default profile image.']);
            exit;
        }
        echo json_encode(['success' => true, 'message' => 'Profile image set to default.', 'imagePath' => $user->profilePic]);
        exit;
    }

    // CASE 2: $_FILES['profile_image'] is set
    $fileError = $_FILES['profile_image']['error'];

    // If there is an error (other than UPLOAD_ERR_NO_FILE), fail immediately
    if ($fileError !== UPLOAD_ERR_OK) {
        echo json_encode(['success' => false, 'message' => 'Upload error code: ' . $fileError]);
        exit;
    }

    // CASE 3: File is set and no error → upload new image
    if (!empty($user->profilePic) && $user->profilePic !== $defaultProfilePic) {
        deleteImageFile($user->profilePic);
    }

    $uploadResult = storeUploadedImage($_FILES['profile_image']);
    if (!$uploadResult['success']) {
        echo json_encode(['success' => false, 'message' => $uploadResult['message']]);
        exit;
    }

    $user->profilePic = $uploadResult['path'];
    if (!$user->save($db)) {
        deleteImageFile($uploadResult['path']);
        echo json_encode(['success' => false, 'message' => 'Failed to update user profile image.']);
        exit;
    }

    echo json_encode(['success' => true, 'message' => 'Profile image updated.', 'imagePath' => $user->profilePic]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Server error: ' . $e->getMessage()]);
}
