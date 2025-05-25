<?php 
declare(strict_types=1);
session_start();

require_once(__DIR__ . '/../database/db-connection.php');
require_once(__DIR__ . '/../classes/user-class.php');

$db = getDatabase();


if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'error' => 'Invalid CSRF token']);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_POST['new_password']) && !isset($_POST['confirm_new_password'])) {

    $userId = $_SESSION['user_id'] ?? null;
    if (!$userId) {
        echo json_encode(['success' => false, 'error' => 'User is not logged in']);
        exit;
    }

    $name     = trim($_POST['name']);
    $username = trim($_POST['username']);
    $bio      = trim($_POST['bio']);
    $location = trim($_POST['location']);
    $email    = trim($_POST['email']);
    $timezone = trim($_POST['timezone']);

    $errors = User::updateFreelancerProfile($db, $userId, $name, $username, $bio, $location, $email, $timezone);

    if (empty($errors)) {
        header('Content-Type: application/json');
        echo json_encode(['success' => true, 'errors' => [], 'message' => 'Profile updated successfully.', 'redirect' => '../pages/freelancerprofile.php']);
        exit();
    } else {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'error' => $errors]);
        exit();
    }
    exit();
} else {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'error' => 'Invalid request method.']);
    exit();
}
?>