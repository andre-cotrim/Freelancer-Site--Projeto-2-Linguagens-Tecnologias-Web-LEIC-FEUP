<?php

declare(strict_types=1);
session_start();

$filename = pathinfo(__FILE__, PATHINFO_FILENAME);

require_once(__DIR__ . '/../database/db-connection.php');
require_once(__DIR__ . '/../classes/category-class.php');
require_once(__DIR__ . '/../classes/service-class.php');
require_once(__DIR__ . '/../templates/common-tpl.php');
require_once(__DIR__ . '/../templates/category-tpl.php');
require_once(__DIR__ . '/../templates/service-tpl.php');

$db = getDatabase();

$orderBy = $_GET['orderBy'] ?? 'relevancy';
$orderDir = $_GET['orderDir'] ?? 'desc';

$categoryIds = isset($_GET['category']) ? array_map('intval', $_GET['category']) : [];
$languageIds = isset($_GET['language']) ? array_map('intval', $_GET['language']) : [];

$searchText = $_GET['search'] ?? null;

$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$limit = 15;
$offset = ($page - 1) * $limit;

$totalServices = Service::countFilteredServices($db, $categoryIds, $languageIds, $searchText);
$services = Service::getFilteredServices($db, $categoryIds, $languageIds, $searchText, $limit, $offset, $orderBy, $orderDir);
$totalPages = (int)ceil($totalServices / $limit);

drawHeader($filename, ['search-filter-results']);
drawServices($services, $page, $limit, $totalPages);
?>
<input type="hidden" id="csrf-token" value="<?= $_SESSION['csrf_token'] ?? '' ?>">

<?php
drawFooter();
?>