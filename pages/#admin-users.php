<?php

declare(strict_types=1);
require_once(__DIR__ . '/../database/db-connection.php');
require_once(__DIR__ . '/../classes/user-class.php');
require_once(__DIR__ . '/../templates/admin-pages.php');
require_once(__DIR__ . '/../templates/common-tpl.php');


session_start();
$db = getDatabase();


if (!isset($_SESSION['user_id']) && User::isAdmin($db, $_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$userId = $_SESSION['user_id'];

$currentUser = User::getUserById($db, $_SESSION['user_id']);
if ($currentUser->type != 2) {
    die('Acesso restrito a administradores.');
}


// Tornar user admin
if (isset($_POST['make_admin'])) {
    $user = (int)$_POST['user_id'];
    User::makeAdmin($db, $user);
}

// Apagar utilizador
if (isset($_POST['delete_user'])) {
    $user = (int)$_POST['user_id'];
    User::deleteUser($db, $user);
}

// Pesquisa
//mudar depois
$search = trim($_GET['search'] ?? '');
if ($search !== '') {
    $stmt = $db->prepare("SELECT * FROM USER WHERE name LIKE ? OR username LIKE ? OR email LIKE ? ORDER BY id ASC");
    $like = "%$search%";
    $stmt->execute([$like, $like, $like]);
} else {
    $stmt = $db->query("SELECT * FROM USER ORDER BY id ASC");
}
$usersArray = $stmt->fetchAll(PDO::FETCH_ASSOC);

$users = User::arrayToUsers($usersArray);       //isto nao existe?!?!
$currentUser = User::getUserById($db, $userId);
drawHeader("index");
drawAdminUsersTable($users, $currentUser);
?>
<input type="hidden" id="csrf-token" value="<?= $_SESSION['csrf_token'] ?? '' ?>">
