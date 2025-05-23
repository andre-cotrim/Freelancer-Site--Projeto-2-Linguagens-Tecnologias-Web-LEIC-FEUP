<?php

declare(strict_types=1);
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require_once(__DIR__ . '/../templates/common-tpl.php');
require_once(__DIR__ . '/../templates/service-tpl.php');
require_once(__DIR__ . '/../database/db-connection.php');
require_once(__DIR__ . '/../classes/service-class.php');
require_once(__DIR__ . '/../classes/user-class.php');

$db = getDatabase();

try {
    if (!(User::isFreelancer($db, $_SESSION['user_id']) || User::isAdmin($db, $_SESSION['user_id']))) {
        header("Location: client.php");
        exit();
    }
    $services = Service::getServicesByProviderId($db, $_SESSION['user_id']);
} catch (PDOException $e) {
    echo "<p>There was an error, please try again.</p>";
    exit;
}

drawHeader('index',[],["my-services"]);
?>

<h2 class="services-title">My Available Services</h2>
<main>
    <h2 class="services-title">My Available Services</h2>
    <?php drawEditableServices($services); ?>
</main>
<form action="new-service.php" method="get">
    <button type="submit">Create a new service</button>
</form>
<?php
drawFooter();
?>
<input type="hidden" id="csrf-token" value="<?= $_SESSION['csrf_token'] ?? '' ?>">
