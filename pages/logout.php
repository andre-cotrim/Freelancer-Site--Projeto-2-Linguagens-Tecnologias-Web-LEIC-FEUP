<?php

declare(strict_types=1);

session_start();
session_unset();
session_destroy();

header("Location: index.php");
exit();
?>
<input type="hidden" id="csrf-token" value="<?= $_SESSION['csrf_token'] ?? '' ?>">
