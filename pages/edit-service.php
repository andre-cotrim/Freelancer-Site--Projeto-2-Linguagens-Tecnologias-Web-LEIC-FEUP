<?php

declare(strict_types=1);

session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require_once(__DIR__ . '/../database/db-connection.php');
require_once(__DIR__ . '/../templates/common-tpl.php');
require_once(__DIR__ . '/../templates/service-tpl.php');
require_once(__DIR__ . '/../classes/service-class.php');
require_once(__DIR__ . '/../classes/category-class.php');
require_once(__DIR__ . '/../classes/language-class.php');
require_once(__DIR__ . '/../classes/user-class.php');

$db = getDatabase();

try {
    if (!(User::isFreelancer($db, $_SESSION['user_id']) || User::isAdmin($db, $_SESSION['user_id']))) {
        header("Location: client.php");
        exit();
    }

    $serviceId = $_GET['id'] ?? null;
    $userId = $_SESSION['user_id'];

    if (!$serviceId || !is_numeric($serviceId)) {
        header("Location: my-services.php");
        exit();
    }

    $service = Service::getService($db, intval($serviceId));
    if (!$service || $service->providerId !== intval($userId)) {
        header("Location: my-services.php");
        exit();
    }
} catch (PDOException $e) {
    echo "<p>There was an error, please try again.</p>";
    exit;
}

drawHeader('index');
drawEditServiceForm($db, $service);
drawFooter(); 
?>
<script src="/javascript/editprofile.js" defer></script>
<link rel="stylesheet" href="../css/service-form.css">
<input type="hidden" id="csrf-token" value="<?= $_SESSION['csrf_token'] ?? '' ?>">
