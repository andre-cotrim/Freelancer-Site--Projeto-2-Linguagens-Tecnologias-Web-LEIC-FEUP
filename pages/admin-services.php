<?php
require_once(__DIR__ . '/../database/db-connection.php');
require_once(__DIR__ . '/../classes/user-class.php');
require_once(__DIR__ . '/../templates/admin-pages.php');


session_start();
$pdo = getDatabase();

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Só permite acesso a admins
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}
$currentUser = User::getUserById($pdo, $_SESSION['user_id']);
if ($currentUser->type != 2) {
    die('Acesso restrito a administradores.');
}

$addCategoryMsg = "";

// Remover serviço
if (isset($_POST['delete_service'])) {
    $serviceId = (int)$_POST['service_id'];
    $stmt = $pdo->prepare("DELETE FROM SERVICE WHERE id = ?");
    $stmt->execute([$serviceId]);
}

// Adicionar categoria
if (isset($_POST['add_category'])) {
    $category = trim($_POST['category']);
    if ($category !== "") {
        $stmt = $pdo->prepare("INSERT INTO CATEGORY (name) VALUES (?)");
        try {
            $stmt->execute([$category]);
            $addCategoryMsg = "Categoria adicionada!";
        } catch (PDOException $e) {
            $addCategoryMsg = "Erro: " . $e->getMessage();
        }
    }
}

// Pesquisa
$search = trim($_GET['search'] ?? '');
if ($search !== '') {
    $stmt = $pdo->prepare(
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
    $stmt = $pdo->query(
        "SELECT S.*, U.username, U.id as user_id, C.name as category_name
         FROM SERVICE S
         JOIN USER U ON S.provider_id = U.id
         LEFT JOIN CATEGORY C ON S.category = C.id
         ORDER BY S.id ASC"
    );
}
$services = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Todas as categorias para mostrar/adicionar
$categories = $pdo->query("SELECT * FROM CATEGORY ORDER BY name ASC")->fetchAll(PDO::FETCH_ASSOC);

drawAdminServicesTable((array)$services,(array)$categories,$addCategoryMsg,$search);
?>
