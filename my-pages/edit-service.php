<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Freelancer Authors - Main Page</title>
  <link rel="stylesheet" href="service.css">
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

    $stmtUserType = $db->prepare("SELECT type FROM USER WHERE id = :user_id");
    $stmtUserType->bindParam(':user_id', $_SESSION['user_id'], PDO::PARAM_INT);
    $stmtUserType->execute();
    $user = $stmtUserType->fetch(PDO::FETCH_ASSOC);

    if (!$user || $user['type'] < 1) {
        header("Location: ../andre/profile/client.php");
        exit();
    }

    $stmtService = $db->prepare("SELECT description, category, price, max_delivery_time_days, min_delivery_time_days, provider_id FROM SERVICE WHERE id = :service_id");
    $stmtService->bindParam(':service_id', $_GET['id'], PDO::PARAM_INT);
    $stmtService->execute();
    $service = $stmtService->fetch(PDO::FETCH_ASSOC);
    if (!$service || $service['provider_id'] != $_SESSION['user_id']) {
        echo "PROVIDER:" . $service['provider_id'];
        echo "USER:" . $_SESSION['user_id'];
        echo "SERVICE:" . $_GET['id'];
        exit();
    }

    $stmtServiceLanguages = $db->prepare("SELECT language_id FROM SERVICE_LANGUAGE WHERE service_id = :service_id");
    $stmtServiceLanguages->bindParam(':service_id', $_GET['id'], PDO::PARAM_INT);
    $stmtServiceLanguages->execute();
    $serviceLanguages = $stmtServiceLanguages->fetchAll(PDO::FETCH_COLUMN);

    $stmtLanguages = $db->prepare("SELECT id, name FROM LANGUAGE");
    $stmtLanguages->execute();
    $languages = $stmtLanguages->fetchAll(PDO::FETCH_ASSOC);

    $stmtCategories = $db->prepare("SELECT id, name FROM CATEGORY");
    $stmtCategories->execute();
    $categories = $stmtCategories->fetchAll(PDO::FETCH_ASSOC);

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $description = $_POST['description'] ?? null;
        $category = $_POST['category'] ?? null;
        $price = $_POST['price'] ?? null;
        $max_days = $_POST['max_delivery_time_days'] ?? null;
        $min_days = $_POST['min_delivery_time_days'] ?? null;
        $selected_language_ids = $_POST['selected_languages'] ?? [];
        foreach ($selected_language_ids as $key => $value) {
            if (empty($value)) {
                unset($selected_language_ids[$key]);
            }
        }
        $selected_language_ids = array_map('intval', $selected_language_ids);

        if ($description && $category && $price && !empty($selected_language_ids)) {
            try {
                $db->beginTransaction();

                // Update the SERVICE table
                $stmt = $db->prepare("UPDATE SERVICE
                                      SET description = :description,
                                          category = :category,
                                          price = :price,
                                          max_delivery_time_days = :max_days,
                                          min_delivery_time_days = :min_days
                                      WHERE id = :service_id AND provider_id = :provider_id");
                
                $stmt->bindParam(':description', $description);
                $stmt->bindParam(':category', $category);
                $stmt->bindParam(':price', $price);
                $stmt->bindParam(':max_days', $max_days);
                $stmt->bindParam(':min_days', $min_days);
                $stmt->bindParam(':service_id', $_GET['id'], PDO::PARAM_INT);
                $stmt->bindParam(':provider_id', $_SESSION['user_id'], PDO::PARAM_INT);
                
                $stmt->execute();
                
                // Now update SERVICE_LANGUAGE: delete old, insert new
                $stmtDeleteLanguages = $db->prepare("DELETE FROM SERVICE_LANGUAGE WHERE service_id = :service_id");
                $stmtDeleteLanguages->bindParam(':service_id', $_GET['id'], PDO::PARAM_INT);
                $stmtDeleteLanguages->execute();
                
                $stmtLang = $db->prepare("INSERT INTO SERVICE_LANGUAGE (service_id, language_id) VALUES (:service_id, :language_id)");
                foreach ($selected_language_ids as $language_id) {
                    $stmtLang->execute([
                        ':service_id' => $_GET['id'],
                        ':language_id' => $language_id
                    ]);
                }
                
                $db->commit();
                header("Location: my-services.php");
                exit();
            } catch (Exception $e) {
                $db->rollBack();
                echo "<p>Failed to create service: " . htmlspecialchars($e->getMessage()) . "</p>";
            }
        } else {
            echo "<p>Please fill in all required fields.</p>";
        }
    }
} catch (PDOException $e) {
    echo "<p>Connection failed: " . htmlspecialchars($e->getMessage()) . "</p>";
    exit;
}
?>

<h1>Edit Service</h1>

<form method="POST" action="">
    <label for="description">Description:</label><br>
    <textarea id="description" name="description" required><?= htmlspecialchars($service['description'] ?? '') ?></textarea><br><br>

    <label for="category">Category:</label><br>
    <select id="category" name="category" required>
    <?php foreach ($categories as $cat): ?>
        <option value="<?= htmlspecialchars($cat['id']) ?>" <?= (isset($service['category']) && $service['category'] == $cat['id']) ? 'selected' : '' ?>>
            <?= htmlspecialchars($cat['name']) ?>
        </option>
    <?php endforeach; ?>
    </select>
    <label for="price">Price (EUR):</label><br>
    <input type="number" step="0.01" id="price" name="price" min="0.01" value="<?= htmlspecialchars($service['price'] ?? '') ?>" required><br><br>

    <label for="min_delivery_time_days">Minimum Delivery Time (days):</label><br>
    <input type="number" id="min_delivery_time_days" name="min_delivery_time_days" min="0" value="<?= htmlspecialchars($service['min_delivery_time_days'] ?? '') ?>"><br><br>

    <label for="max_delivery_time_days">Maximum Delivery Time (days):</label><br>
    <input type="number" id="max_delivery_time_days" name="max_delivery_time_days" min="0" value="<?= htmlspecialchars($service['max_delivery_time_days'] ?? '') ?>"><br><br>

    <label for="language_input">Languages:</label><br>
    <input type="text" id="language_input" placeholder="Type a language..."><br><br>

    <ul id="selected_languages_list"> 
        <?php foreach ($serviceLanguages as $lang_id): ?>
            <li data-id="<?= htmlspecialchars($lang_id) ?>">
                <?= htmlspecialchars($languages[array_search($lang_id, array_column($languages, 'id'))]['name']) ?>
            </li>
        <?php endforeach; ?>
    </ul>

    <!-- Hidden field to submit selected language IDs -->
    <input type="hidden" name="selected_languages[]" id="selected_languages_ids">

    <button type="submit">Save Service</button>
</form>

<!-- Include the external JS file -->
<script>
    const availableLanguages = <?= json_encode($languages) ?>;
</script>
<script src="language_select.js" defer></script>

</body>
</html>