<?php
declare(strict_types=1);
session_start();
require_once(__DIR__ . '/../database/db-connection.php');
require_once(__DIR__ . '/../classes/category-class.php');
require_once(__DIR__ . '/../classes/user-class.php');
require_once(__DIR__ . '/../classes/service-class.php');
$db = getDatabase();
$userId = $_SESSION['user_id'] ?? null;


if (!$userId) {
    echo json_encode(['success' => false, 'error' => 'Not authenticated']);
    exit();
}

if (!User::isAdmin($db, $userId)) {
    echo json_encode(['success' => false, 'error' => 'Not authorized']);
    exit();
}


if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
    echo json_encode(['success' => false, 'error' => 'Invalid CSRF token']);
    exit();
}

    if (isset($_POST['make_admin'])) {
    $otherUserId = (int)$_POST['user_id'];
    $success = User::makeAdmin($db, $otherUserId);

    header('Content-Type: application/json');
    if ($success) {
        echo json_encode(['success' => true, 'message' => 'User promoted to admin!']);
    } else {
        echo json_encode(['success' => false, 'error' => 'Error promoting user.']);
    }
    exit();
}

    if (isset($_POST['delete_user'])) {
    $otherUserId = (int)$_POST['user_id'];
    $success = User::deleteUser($db, $otherUserId);

    header('Content-Type: application/json');
    if ($success) {
        echo json_encode(['success' => true, 'message' => 'User deleted successfully!']);
    } else {
        echo json_encode(['success' => false, 'error' => 'Error deleting user.']);
    }
    exit();
}

   if (isset($_POST['delete_service'])) {
    $serviceId = (int)$_POST['service_id'];
    $success = Service::deleteService($db, $serviceId);

    header('Content-Type: application/json');
    if ($success) {
        echo json_encode(['success' => true, 'message' => 'Service deleted successfully!']);
    } else {
        echo json_encode(['success' => false, 'error' => 'Error deleting service.']);
    }
    exit();
}

    if (isset($_POST['add_category'])) {
    $category = trim($_POST['category']);
    $stmt = $db->prepare("INSERT INTO CATEGORY (name) VALUES (?)");
    $success = $stmt->execute([$category]);

    header('Content-Type: application/json');
    if ($success) {
        $id = $db->lastInsertId();
        echo json_encode(['success' => true,'message' => 'Category added successfully!','category' => ['id' => $id, 'name' => $category]]);
    } else {
        echo json_encode(['success' => false, 'error' => 'Error adding category.']);
    }
    exit();
}
    if (isset($_POST['delete_category'])) {
        $categoryId = (int)$_POST['category_id'];
         $success = Category::deleteCategory($db, $categoryId);

    header('Content-Type: application/json');
    if ($success) {
        echo json_encode(['success' => true, 'message' => 'Category deleted successfully!']);
    } else {
        echo json_encode(['success' => false, 'error' => 'Error deleting category.']);
    }
    exit();
    }

   if (isset($_POST['add_language'])) {
    $language = trim($_POST['language']);
    $stmt = $db->prepare("INSERT INTO LANGUAGE (name) VALUES (?)");
    $success = $stmt->execute([$language]);

    header('Content-Type: application/json');
    if ($success) {
        $id = $db->lastInsertId();
        echo json_encode(['success' => true, 'message' => 'Language added successfully!', 'language' => ['id' => $id, 'name' => $language]]);
    } else {
        echo json_encode(['success' => false, 'error' => 'Error adding language.']);
    }
    exit();
}

if (isset($_POST['delete_language'])) {
    $languageId = (int)$_POST['language_id'];
    $stmt = $db->prepare("DELETE FROM LANGUAGE WHERE id = ?");
    $success = $stmt->execute([$languageId]);

    header('Content-Type: application/json');
    if ($success) {
        echo json_encode(['success' => true, 'message' => 'Language deleted successfully!']);
    } else {
        echo json_encode(['success' => false, 'error' => 'Error deleting language.']);
    }
    exit();
}
?>