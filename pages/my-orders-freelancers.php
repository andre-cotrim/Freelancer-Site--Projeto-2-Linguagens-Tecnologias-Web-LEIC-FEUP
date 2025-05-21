<?php
declare(strict_types = 1);
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require_once(__DIR__ . '/../templates/common-tpl.php');
require_once(__DIR__ . '/../templates/order-tpl.php');
require_once(__DIR__ . '/../database/db-connection.php');
require_once(__DIR__ . '/../classes/order-class.php');
require_once(__DIR__ . '/../classes/user-class.php');
require_once(__DIR__ . '/../classes/service-class.php');
require_once(__DIR__ . '/../classes/language-class.php');

$db = getDatabase();

try {
  if (!(User::isFreelancer($db, $_SESSION['user_id']) || User::isAdmin($db, $_SESSION['user_id']))) {
      header("Location: client.php");
      exit();
  }
  $orders = Order::getOrdersByProvider($db, $_SESSION['user_id']);

  $categorizedOrders = Order::categorizeOrdersByStatus($orders);
  
  $pendingOrders = $categorizedOrders['pending'];
  $openOrders = $categorizedOrders['open'];
  $completedOrders = $categorizedOrders['completed'];
} catch (PDOException $e) {
  echo "<p>Connection failed: " . htmlspecialchars($e->getMessage()) . "</p>";
  exit();
}

drawHeader('index');
?>

<script src="/../javascript/my-orders-freelancers.js" defer></script>

<button id="view-sent">Sent Orders</button>
<button id="view-received">Received Orders</button>

<main id="orders-container">
<?php renderOrderSections(
    $pendingOrders,
    $openOrders,
    $completedOrders
); ?>
</main>


<?php
drawFooter();
?>