<?php
declare(strict_types = 1);
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require_once(__DIR__ . '/../templates/common-tpl.php');
require_once(__DIR__ . '/../templates/service-tpl.php');
require_once(__DIR__ . '/../database/db-connection.php');
require_once(__DIR__ . '/../classes/service-class.php');
require_once(__DIR__ . '/../classes/user-class.php');

$db = getDatabase();

try {
    if (!(User::isFreelancer($db, $_SESSION['user_id']) || User::isAdmin($db, $_SESSION['user_id']))) {
        header("Location: client.php");
        exit();
    }
    $services = Service::getServicesByProviderId($db, $_SESSION['user_id']);
  } catch (PDOException $e) {
      echo "<p>Connection failed: " . htmlspecialchars($e->getMessage()) . "</p>";
      exit;
  }

  drawHeader('index');
?>

<form action="new-service.php" method="get" style="margin-bottom: 1em;">
    <button type="submit">Create a new service</button>
</form>

<main>
  <h2>My Available Services</h2>
  <?php drawEditableServices($services);?>
</main>

<?php
drawFooter();
?>