<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Freelancer Authors - Main Page</title>
</head>
<body>
<?php
  try {
      $db = new PDO('sqlite:../database/database.db');
      $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
      
      // Retrieve categories
      $stmtCategories = $db->prepare("SELECT name FROM CATEGORY");
      $stmtCategories->execute();
      $categories = $stmtCategories->fetchAll();

      // Retrieve services
      $stmtRequests = $db->prepare("SELECT name, username, email, motivation FROM FREELANCER_REQUEST JOIN USER ON FREELANCER_REQUEST.user_id=USER.id"); // Assuming buyer_id is 1 for demonstration
      $stmtRequests->execute();
      $requests = $stmtRequests->fetchAll();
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
  <h2>Freelancer Requests</h2>
  <section aria-label="List of Requests to become a Freelancer">
      <?php if (!empty($requests)) : ?>
        <?php foreach ($requests as $request) : ?>
          <article id="freelancer-request">
            <h3>Requested by: <?php echo htmlspecialchars($request['name'], ENT_QUOTES, 'UTF-8'); ?></h3>
            <p>Username: <?php echo htmlspecialchars($request['username'], ENT_QUOTES, 'UTF-8'); ?></p>
            <p>Email: <?php echo htmlspecialchars($request['email'], ENT_QUOTES, 'UTF-8'); ?></p>
            <p>Motivation: <?php echo htmlspecialchars($request['motivation'], ENT_QUOTES, 'UTF-8'); ?></p>
            <button type="button">Accept</button>
            <button type="button">Reject</button>
          </article>
        <?php endforeach; ?>
      <?php else : ?>
        <p>No requests yet.</p>
      <?php endif; ?>
  </section>
</main>

<footer>
  <p>&copy; <?php echo date("Y"); ?> Freelancer Authors. All rights reserved.</p>
</footer>

</body>
</html>