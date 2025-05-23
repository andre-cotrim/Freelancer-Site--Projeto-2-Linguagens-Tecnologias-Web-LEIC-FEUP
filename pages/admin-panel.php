<?php
session_start();

require_once(__DIR__ . '/../database/db-connection.php');
require_once(__DIR__ . '/../classes/user-class.php');
require_once(__DIR__ . '/../classes/service-class.php');
require_once(__DIR__ . '/../templates/admin-pages.php');
require_once(__DIR__ . '/../templates/common-tpl.php');
require_once(__DIR__ . '/../api/admin-actions.php');

$db = getDatabase();
$error ="";

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$currentUser = User::getUserById($db, $_SESSION['user_id']);
if ($currentUser->type != 2) {
    die('Acesso restrito a administradores.');
}

$addCategoryMsg = handleAdminActions($db);

$addLanguageMsg = handleAddLanguage($db);

$users = User::getAllUsers($db);

$services = Service::getAllServices($db); //get all services

$categories = Category::getCategories($db);

$languages = Language::getAllLanguages($db);

drawHeader("index");
drawAdminPanel($currentUser, $users, $services, $categories, $languages, $addCategoryMsg, $addLanguageMsg);
drawFooter();
?>
<script src="/javascript/dynamic-admin-panel.js"></script>
<input type="hidden" id="csrf-token" value="<?= $_SESSION['csrf_token'] ?? '' ?>">
