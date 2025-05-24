<?php

declare(strict_types=1);
require_once(__DIR__ . '/../database/db-connection.php');
require_once(__DIR__ . '/../classes/service-class.php');
require_once(__DIR__ . '/../classes/review-class.php');

$db = getDatabase();

$categoryIds = isset($_GET['category']) ? array_map('intval', $_GET['category']) : [];
$languageIds = isset($_GET['language']) ? array_map('intval', $_GET['language']) : [];
$searchText = $_GET['search'] ?? null;

$orderBy = $_GET['orderBy'] ?? 'relevancy';
$orderDir = $_GET['orderDir'] ?? 'desc';

$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$limit = 15;
$offset = ($page - 1) * $limit;

$totalServices = Service::countFilteredServices($db, $categoryIds, $languageIds, $searchText);
$services = Service::getFilteredServices(
  $db,
  $categoryIds,
  $languageIds,
  $searchText,
  $limit,
  $offset,
  $orderBy,
  $orderDir
);

$totalPages = (int)ceil($totalServices / $limit);

header('Content-Type: application/json');
echo json_encode([
  'services' => $services,
  'totalPages' => $totalPages,
  'currentPage' => $page,
]);
