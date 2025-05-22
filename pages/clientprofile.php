<?php
require_once(__DIR__ . '/../templates/common-tpl.php');
require_once(__DIR__ . '/../database/db-connection.php');
require_once(__DIR__ . '/../templates/profile-tpl.php');

session_start();
$pdo = getDatabase();

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

try {

    $userId = $_SESSION['user_id'];

    $client = User::getUserById($pdo, $userId); 

    if (!$client) {
        die("Error: Cliente not found.");
    }

} catch (PDOException $e) {
    die("Erro ao conectar ao banco de dados: " . $e->getMessage());
}

drawHeader("index");
drawClientProfile($client);
drawFooter();
?>
<script src="../javascript/profile-tab.js"></script>