<?php
require_once(__DIR__ . '/../database/db-connection.php');
require_once(__DIR__ . '/../classes/user-class.php');
require_once(__DIR__ . '/../classes/service-class.php');
require_once(__DIR__ . '/../templates/admin-pages.php');
require_once(__DIR__ . '/../templates/common-tpl.php');

session_start();
$db = getDatabase();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$currentUser = User::getUserById($db, $_SESSION['user_id']);
if ($currentUser->type != 2) {
    die('Acesso restrito a administradores.');
}

$addCategoryMsg = '';

if (isset($_POST['make_admin'])) {
    $user = (int)$_POST['user_id'];
    User::makeAdmin($db, $user);
}
if (isset($_POST['delete_user'])) {
    $user = (int)$_POST['user_id'];
    User::deleteUser($db, $user);
}
if (isset($_POST['delete_service'])) {
    $serviceId = (int)$_POST['service_id'];
    Service::deleteService($db, $serviceId);
}
if (isset($_POST['add_category'])) {
    $category = trim($_POST['category']);
    $addCategoryMsg = addCategory($db, $category);
}

$addLanguageMsg = '';

if (isset($_POST['add_language'])) {
    $language = trim($_POST['language']);
    if ($language !== '') {
        $stmt = $db->prepare("INSERT OR IGNORE INTO LANGUAGE (name) VALUES (?)");
        if ($stmt->execute([$language])) {
            $addLanguageMsg = "Linguagem adicionada!";
        } else {
            $addLanguageMsg = "Erro ao adicionar linguagem.";
        }
    }
}

// Pesquisa -> trocar depois
$search = trim($_GET['search'] ?? '');

// Users
if ($search !== '') {
    $stmt = $db->prepare("SELECT * FROM USER WHERE name LIKE ? OR username LIKE ? OR email LIKE ? ORDER BY id ASC");
    $like = "%$search%";
    $stmt->execute([$like, $like, $like]);
} else {
    $stmt = $db->query("SELECT * FROM USER ORDER BY id ASC");
}
$usersArray = $stmt->fetchAll(PDO::FETCH_ASSOC);
$users = User::arrayToUsers($usersArray);

// Services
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

// Categories
$categoriesArray = $db->query("SELECT * FROM CATEGORY ORDER BY name ASC")->fetchAll(PDO::FETCH_ASSOC);
$categories = Category::arrayToCategories($categoriesArray);

//meter classes
$languagesArray = $db->query("SELECT * FROM LANGUAGE ORDER BY name ASC")->fetchAll(PDO::FETCH_ASSOC);

drawHeader("index");
?>


<h1>Admin Panel</h1>

<button class="accordion">Users</button>
<div class="panel">
    <?php drawAdminUsersTable($users, $currentUser); ?>
</div>

<button class="accordion">Services</button>
<div class="panel">
    <?php drawAdminServicesTable($services, $search); ?>
</div>

<button class="accordion">Categories</button>
<div class="panel">
    <?php drawAdminCategoriesTable($categories, $addCategoryMsg); ?>
</div>

<!-- nao ta a conseguir buscar as linguagens -->
<button class="accordion">Languages</button>
<div class="panel">
    <?php drawAdminLanguagesTable($languagesArray, $addLanguageMsg); ?>
</div>
<script src="/javascript/dynamic-admin-panel.js"></script>