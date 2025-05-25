<?php

declare(strict_types=1);

session_start();

$filename = pathinfo(__FILE__, PATHINFO_FILENAME);

require_once(__DIR__ . '/../database/db-connection.php');
require_once(__DIR__ . '/../classes/user-class.php');
require_once(__DIR__ . '/../classes/service-class.php');
require_once(__DIR__ . '/../classes/review-class.php');
require_once(__DIR__ . '/../templates/common-tpl.php');
require_once(__DIR__ . '/../templates/service-tpl.php');


$db = getDatabase();

$serviceId = (int)$_GET['id'];

$service = Service::getService($db, $serviceId);
$services = Service::getFilteredServices($db, [], [], null, null, null, null, '', 4, $serviceId, $service->providerId);
$provider = User::getUserById($db, $service->providerId);

drawHeader($filename, ["load-reviews"]);
drawService($services, $service);
?>
<input type="hidden" id="csrf-token" value="<?= $_SESSION['csrf_token'] ?? '' ?>">

<?php
drawFooter();
?>