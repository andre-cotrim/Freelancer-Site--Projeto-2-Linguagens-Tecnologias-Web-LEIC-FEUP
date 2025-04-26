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
      $stmtServices = $db->prepare("SELECT description, image_path, id FROM SERVICE WHERE provider_id = 2"); // Assuming freelancer id is 2 for demonstration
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

<form action="new_service.php" method="get" style="margin-bottom: 1em;">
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
            <p> Languages:
              <?php foreach ($servicesLanguages[$service['id']] as $language) : echo htmlspecialchars($language[0], ENT_QUOTES, 'UTF-8'); endforeach ?>
            </p>
            <button type="button">Edit</button>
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
