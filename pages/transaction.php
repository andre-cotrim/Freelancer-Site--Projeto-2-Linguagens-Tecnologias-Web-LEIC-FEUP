<?php

declare(strict_types=1);

session_start();

require_once(__DIR__ . '/../templates/common-tpl.php');
require_once(__DIR__ . '/../templates/transaction-tpl.php');

if (!isset($_POST['service_id'])) {
    http_response_code(400);
    echo "Invalid request.";
    exit;
}

$buyerId = $_SESSION['user_id'] ?? null;
if (!$buyerId) {
    header("Location: ../pages/login.php");
    exit;
}

drawHeader("transaction",["payment"]);
drawTransactionForm();
?>
<input type="hidden" id="csrf-token" value="<?= $_SESSION['csrf_token'] ?? '' ?>">

<?php
drawFooter();
?>