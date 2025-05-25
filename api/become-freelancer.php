<?php
declare(strict_types=1);
session_start();

require_once(__DIR__ . '/../classes/freelancer-request-class.php');
require_once(__DIR__ . '/../database/db-connection.php');


ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$db = getDatabase();
if (
    !isset($_POST['csrf_token'], $_SESSION['csrf_token']) ||
    !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
) {
    http_response_code(403);
    die("Invalid CSRF token.");
}

$id = $_SESSION['user_id'] ?? null;
if (!$id) {
    header("Location: ../pages/login.php");
    exit();
}

    try {
        $motivation = $_POST['motivation'];

        FreelancerRequest::createRequest($db, $id, $motivation);

        header("Location: ../pages/becomefreelancer.php");
    } catch (PDOException $e) {
        die("There was an error, please try again.");
    }
?>