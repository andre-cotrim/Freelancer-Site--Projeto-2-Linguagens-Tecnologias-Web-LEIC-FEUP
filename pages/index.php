<?php
  declare(strict_types = 1);

  session_start();

  $filename = pathinfo(__FILE__, PATHINFO_FILENAME);

  require_once(__DIR__ . '/../database/db-connection.php');
  require_once(__DIR__ . '/../classes/category-class.php');
  require_once(__DIR__ . '/../classes/service-class.php');
  require_once(__DIR__ . '/../templates/common-tpl.php');
  require_once(__DIR__ . '/../templates/category-tpl.php');
  require_once(__DIR__ . '/../templates/service-tpl.php');


  $db = getDatabase();

  $categoryId = isset($_POST['category_id']) ? (int)$_POST['category_id'] : 0;

  $searchText = isset($_GET['search']) ? $_GET['search'] : null;

  $page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
  $limit = 14;
  $offset = ($page - 1) * $limit;

  $totalServices = Service::countFilteredServices($db, $categoryId, $searchText);

  $services = Service::getFilteredServices($db, $categoryId, $searchText,$limit, $offset);

  drawHeader($filename);
  drawServices($services);

  $totalPages = (int)ceil($totalServices / $limit);
  drawPagination($page, $limit, $totalPages);
  drawFooter();
?>