<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Freelancer Authors - Main Page</title>
  <link rel="stylesheet" href="my-orders.css">
</head>
<body>
<?php
  session_start();

  if (!isset($_SESSION['user_id'])) {
      header("Location: ../login/login.php");
      exit();
  }
  try {
      $db = new PDO('sqlite:../database/database.db');
      $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

      // Check if the logged-in user's type is 1
      $stmtUserType = $db->prepare("SELECT type FROM USER WHERE id = :user_id");
      $stmtUserType->bindParam(':user_id', $_SESSION['user_id'], PDO::PARAM_INT);
      $stmtUserType->execute();
      $user = $stmtUserType->fetch(PDO::FETCH_ASSOC);

      if (!$user || $user['type'] < 1) {
          header("Location: ../andre/profile/client.php");
          exit();
      }
      
      // Retrieve categories
      $stmtCategories = $db->prepare("SELECT name FROM CATEGORY");
      $stmtCategories->execute();
      $categories = $stmtCategories->fetchAll();

      // Retrieve services
      $stmtServices = $db->prepare("SELECT description, image_path, LANGUAGE.name as language, status, ORDERS.id as id FROM ORDERS JOIN SERVICE ON SERVICE.id=ORDERS.service_id JOIN LANGUAGE ON LANGUAGE.id=ORDERS.service_language WHERE SERVICE.provider_id = :provider_id");
      $stmtServices->bindParam(':provider_id', $_SESSION['user_id'], PDO::PARAM_INT);
      $stmtServices->execute();
      $services = $stmtServices->fetchAll();
      $pendingOrders = array_filter($services, function($service) {
          return $service['status'] === 0;
      });
      $openOrders = array_filter($services, function($service) {
          return $service['status'] === 1;
      });
      $completedOrders = array_filter($services, function($service) {
          return $service['status'] === 2;
      });
      $cancelledOrders = array_filter($services, function($service) {
          return $service['status'] === 3;
      });
  } catch (PDOException $e) {
      echo "<p>Connection failed: " . htmlspecialchars($e->getMessage()) . "</p>";
      exit;
  }
?>
<header>
  <h1>Freelancer Authors</h1>
    <ul aria-label="List of Service Categories">
      <?php if (!empty($categories)) : ?>
        <?php foreach ($categories as $category) : ?>
          <li>
            <a href="#">
              <?php echo htmlspecialchars($category['name'], ENT_QUOTES, 'UTF-8'); ?>
            </a>
          </li>
        <?php endforeach; ?>
      <?php else : ?>
        <li>No categories available</li>
      <?php endif; ?>
    </ul>
</header>

<main>
<?php if (!empty($pendingOrders)) : ?>
  <h2>My Pending Orders</h2>
  <section id="pending-orders">
      <?php foreach ($pendingOrders as $order) : ?>
        <article id="pending-order" data-order-id="<?= (int)$order['id'] ?>">
          <figure>
            <img 
              src="<?php echo htmlspecialchars($order['image_path'], ENT_QUOTES, 'UTF-8'); ?>" 
              alt="Order Image"
            >
            <figcaption><?php echo htmlspecialchars($order['description'], ENT_QUOTES, 'UTF-8'); ?></figcaption>
          </figure>
          <p>Language: <?php echo htmlspecialchars($order['language'], ENT_QUOTES, 'UTF-8'); ?></p>
          <button data-action="accept" data-order-id="<?= (int)$order['id'] ?>">Accept</button>
          <button data-action="reject" data-order-id="<?= (int)$order['id'] ?>">Reject</button>
        </article>
      <?php endforeach; ?>
  </section>
<?php endif; ?>

<?php if (!empty($openOrders)) : ?>
  <h2>My Open Orders</h2>
  <section id="open-orders">
      <?php foreach ($openOrders as $order) : ?>
        <article id="open-order">
          <figure>
            <img 
              src="<?php echo htmlspecialchars($order['image_path'], ENT_QUOTES, 'UTF-8'); ?>" 
              alt="Order Image"
            >
            <figcaption><?php echo htmlspecialchars($order['description'], ENT_QUOTES, 'UTF-8'); ?></figcaption>
          </figure>
          <p>Language: <?php echo htmlspecialchars($order['language'], ENT_QUOTES, 'UTF-8'); ?></p>
        </article>
      <?php endforeach; ?>
  </section>
<?php endif; ?>

<?php if (!empty($completedOrders)) : ?>
  <h2>My Completed Orders</h2>
  <section id="completed-orders">
      <?php foreach ($completedOrders as $order) : ?>
        <article id="completed-order">
          <figure>
            <img 
              src="<?php echo htmlspecialchars($order['image_path'], ENT_QUOTES, 'UTF-8'); ?>" 
              alt="Order Image"
            >
            <figcaption><?php echo htmlspecialchars($order['description'], ENT_QUOTES, 'UTF-8'); ?></figcaption>
          </figure>
          <p>Language: <?php echo htmlspecialchars($order['language'], ENT_QUOTES, 'UTF-8'); ?></p>
        </article>
      <?php endforeach; ?>
  </section>
<?php endif; ?>

<?php if (!empty($cancelledOrders)) : ?>
  <h2>My Cancelled Orders</h2>
  <section id="cancelled-orders">
      <?php foreach ($cancelledOrders as $order) : ?>
        <article id="cancelled-order">
          <figure>
            <img 
              src="<?php echo htmlspecialchars($order['image_path'], ENT_QUOTES, 'UTF-8'); ?>" 
              alt="Order Image"
            >
            <figcaption><?php echo htmlspecialchars($order['description'], ENT_QUOTES, 'UTF-8'); ?></figcaption>
          </figure>
          <p>Language: <?php echo htmlspecialchars($order['language'], ENT_QUOTES, 'UTF-8'); ?></p>
        </article>
      <?php endforeach; ?>
  </section>
<?php endif; ?>

<?php if (
    empty($pendingOrders) &&
    empty($openOrders) &&
    empty($completedOrders) &&
    empty($cancelledOrders)
) : ?>
  <section id="no-orders">
    <p>No orders yet.</p>
  </section>
<?php endif; ?>
</main>

<footer>
  <p>&copy; <?php echo date("Y"); ?> Freelancer Authors. All rights reserved.</p>
</footer>

<script src="orders.js" defer></script>

</body>
</html>
