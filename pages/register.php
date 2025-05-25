<?php
declare(strict_types=1);
session_start();

require_once(__DIR__ . '/../templates/common-tpl.php');
require_once(__DIR__ . '/../database/db-connection.php');
require_once(__DIR__ . '/../templates/auth-tpl.php');
require_once(__DIR__ . '/../classes/register-class.php');

$db = getDatabase();
$filename = pathinfo(__FILE__, PATHINFO_FILENAME);


drawHeader($filename,["register", "toggle-password"]); 
?>
<body class="bg">
<?php
drawRegister();
  ?>
</body>
<?php
drawFooter();
?>
<input type="hidden" id="csrf-token" value="<?= $_SESSION['csrf_token'] ?? '' ?>">
