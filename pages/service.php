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
$provider = User::getUserById($db, $service->providerId);
$reviews = Review::getAllForService($db, $service->id);
$avgRating = Review::getAverageRating($db, $service->id);

drawHeader($filename);
drawService($service, $provider, $reviews, $avgRating);
drawFooter();
?>
<input type="hidden" id="csrf-token" value="<?= $_SESSION['csrf_token'] ?? '' ?>">
