<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Freelancer Authors - Main Page</title>
  <link rel="stylesheet" href="my-services.css">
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
      $stmtServices = $db->prepare("SELECT description, image_path, id, price FROM SERVICE WHERE provider_id = :provider_id"); // Assuming freelancer id is 2 for demonstration
      $stmtServices->bindParam(':provider_id', $_SESSION['user_id'], PDO::PARAM_INT);
      $stmtServices->execute();
      $services = $stmtServices->fetchAll();

      $servicesLanguages = [];
      $stmtLanguages = $db->prepare("
          SELECT LANGUAGE.name 
          FROM SERVICE_LANGUAGE 
          JOIN LANGUAGE ON SERVICE_LANGUAGE.language_id = LANGUAGE.id 
          WHERE SERVICE_LANGUAGE.service_id = :service_id
      ");
  
      foreach ($services as $service) {
          $stmtLanguages->bindValue(':service_id', $service['id'], PDO::PARAM_INT);
          $stmtLanguages->execute();
          $languages = $stmtLanguages->fetchAll(); // fetch names only
          $servicesLanguages[$service['id']] = $languages;
      }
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

<form action="new-service.php" method="get" style="margin-bottom: 1em;">
    <button type="submit">Create a new service</button>
</form>

<main>
  <h2>My Available Services</h2>
  <section>
      <?php if (!empty($services)) : ?>
        <?php foreach ($services as $service) : ?>
          <article id="available-service">
            <figure>
              <img 
                src="<?php echo htmlspecialchars($service['image_path'], ENT_QUOTES, 'UTF-8'); ?>" 
                alt="Order Image"
              >
              <figcaption><?php echo htmlspecialchars($service['description'], ENT_QUOTES, 'UTF-8'); ?></figcaption>
            </figure>
            <p> Price: <?php echo $service['price'] ?> </p>
            <p> Languages:
              <?php foreach ($servicesLanguages[$service['id']] as $language) : echo htmlspecialchars($language[0], ENT_QUOTES, 'UTF-8'); endforeach ?>
            </p>
            <form action="edit-service.php" method="get" style="margin-bottom: 1em;">
              <input type="hidden" name="id" value="<?= (int)$service['id'] ?>">
              <button type="submit">Edit</button>
            </form>
          </article>
        <?php endforeach; ?>
      <?php else : ?>
        <p>No services yet.</p>
      <?php endif; ?>
  </section>
</main>

<footer>
  <p>&copy; <?php echo date("Y"); ?> Freelancer Authors. All rights reserved.</p>
</footer>

</body>
</html>
