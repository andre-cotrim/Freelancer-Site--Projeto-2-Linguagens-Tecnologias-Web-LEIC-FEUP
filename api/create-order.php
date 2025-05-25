<?php

declare(strict_types=1);

session_start();

require_once(__DIR__ . '/../database/db-connection.php');
require_once(__DIR__ . '/../classes/user-class.php');
require_once(__DIR__ . '/../classes/order-class.php');
require_once(__DIR__ . '/../classes/service-class.php');
require_once(__DIR__ . '/../classes/language-class.php');

if (!isset($_POST['service_id'], $_POST['service_language'], $_SESSION['user_id'])) {
    http_response_code(400);
    echo "Invalid request.";
    exit;
}

if (!isset($_POST['csrf_token'], $_SESSION['csrf_token']) ||
    !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
    http_response_code(403);
    echo "Invalid CSRF token.";
    exit;
}

$db = getDatabase();

$buyerId        = (int)$_SESSION['user_id'];
$serviceId      = (int)$_POST['service_id'];
$serviceLanguage = (int)$_POST['service_language'];
$comment        = trim($_POST['comment'] ?? '');
if (strlen($comment) > 100) {
    http_response_code(400);
    echo "Comment is too long. Maximum 100 characters allowed.";
    exit;
}

// 1) Validate service
$service = Service::getService($db, $serviceId);
$price          = (int)$_POST['price_slider'] ?? $service->price;
if (!$service) {
    header("Location: index.php?error=ServiceNotFound");
    exit;
}

// 2) Validate language
if (!in_array($serviceLanguage, $service->languageIds, true)) {
    header("Location: index.php?error=InvalidLanguage");
    exit;
}
$languageName = Language::name($db, $serviceLanguage);
if (!$languageName) {
    header("Location: index.php?error=LanguageNotFound");
    exit;
}

// 3) Create order
$order = new Order(
    0,                         // id (auto-increment)
    $buyerId,
    null,                      // providerId not stored here
    $serviceId,
    $service->description,
    $service->imagePath,
    $serviceLanguage,
    $languageName,
    date('Y-m-d H:i:s'),
    $comment,
    0,                         // status = pending
    null,
    $price
);

$ok = $order->createOrder($db);

if (!$ok) {
    // Creation failed
    header("Location: ../pages/index.php");
    exit;
}

// 4) Redirect on success
if ($comment !== '') {
    $providerId = $service->providerId;
    $commentEncoded = urlencode($comment);
    header("Location: ../pages/messages.php?contact_id={$providerId}&order_comment={$commentEncoded}");
    exit;
} else if (User::isFreelancer($db, $buyerId)) {
    header("Location: ../pages/my-orders-freelancers.php");
} else {
    header("Location: ../pages/my-orders-clients.php");
}
exit;
