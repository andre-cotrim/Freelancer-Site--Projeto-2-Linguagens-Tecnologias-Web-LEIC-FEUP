<?php

declare(strict_types=1);
require_once(__DIR__ . '/../database/db-connection.php');
require_once(__DIR__ . '/../classes/user-class.php');
require_once(__DIR__ . '/../templates/admin-pages.php');
require_once(__DIR__ . '/../classes/service-class.php');
require_once(__DIR__ . '/../templates/common-tpl.php');


session_start();
$db = getDatabase();

// Só permite acesso a admins
if (!isset($_SESSION['user_id']) && User::isAdmin($db, $_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$currentUser = User::getUserById($db, $_SESSION['user_id']);
if ($currentUser->type != 2) {
    die('Acesso restrito a administradores.');
}

$addCategoryMsg = "";

// Remover serviço
if (isset($_POST['delete_service'])) {
    $serviceId = (int)$_POST['service_id'];
    Service::deleteService($db, $serviceId);
}

// Adicionar categoria
if (isset($_POST['add_category'])) {
    $category = trim($_POST['category']);
    $addCategoryMsg = Category::addCategory($db, $category);
}

// Pesquisa
//Fazer depois
$search = trim($_GET['search'] ?? '');
if ($search !== '') {
    $stmt = $db->prepare(
        "SELECT S.*, U.username, U.id as user_id, C.name as category_name
         FROM SERVICE S
         JOIN USER U ON S.provider_id = U.id
         LEFT JOIN CATEGORY C ON S.category = C.id
         WHERE S.description LIKE ? OR U.username LIKE ? OR C.name LIKE ?
         ORDER BY S.id ASC"
    );
    $like = "%$search%";
    $stmt->execute([$like, $like, $like]);
} else {
    $stmt = $db->query(
        "SELECT S.*, U.username, U.id as user_id, C.name as category_name
         FROM SERVICE S
         JOIN USER U ON S.provider_id = U.id
         LEFT JOIN CATEGORY C ON S.category = C.id
         ORDER BY S.id ASC"
    );
}
$servicesArray = $stmt->fetchAll(PDO::FETCH_ASSOC);
$services = Service::arrayToServices($db, $servicesArray);
// Todas as categorias para mostrar/adicionar
$categoriesArray = $db->query("SELECT * FROM CATEGORY ORDER BY name ASC")->fetchAll(PDO::FETCH_ASSOC);
$categories = Category::arrayToCategories($categoriesArray); // isto nao existe?!?!
drawHeader("index");
drawAdminServicesTable($services, $search);
drawAdminCategoriesTable($categories, $addCategoryMsg);
?>
<input type="hidden" id="csrf-token" value="<?= $_SESSION['csrf_token'] ?? '' ?>">
