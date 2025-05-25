<?php

declare(strict_types=1);

session_start();

$filename = pathinfo(__FILE__, PATHINFO_FILENAME);

require_once(__DIR__ . '/../database/db-connection.php');
require_once(__DIR__ . '/../templates/common-tpl.php');
require_once(__DIR__ . '/../templates/requests-tpl.php');

$db = getDatabase();

drawHeader($filename); // temporary header name, should be changed to $filename but i dont have a css for in the moment
drawRequests(array());
?>
<input type="hidden" id="csrf-token" value="<?= $_SESSION['csrf_token'] ?? '' ?>">

<?php
drawFooter();
?>