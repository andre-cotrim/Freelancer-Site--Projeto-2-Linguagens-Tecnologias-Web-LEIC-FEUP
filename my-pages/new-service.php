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

                $stmt = $db->prepare("INSERT INTO SERVICE (description, category, price, max_delivery_time_days, min_delivery_time_days, provider_id) 
                                      VALUES (:description, :category, :price, :max_days, :min_days, :provider_id)");
                $stmt->bindParam(':description', $description);
                $stmt->bindParam(':category', $category);
                $stmt->bindParam(':price', $price);
                $stmt->bindParam(':max_days', $max_days);
                $stmt->bindParam(':min_days', $min_days);
                $stmt->bindParam(':provider_id', $_SESSION['user_id'], PDO::PARAM_INT);
                $stmt->execute();

                $service_id = $db->lastInsertId();

                $stmtLang = $db->prepare("INSERT INTO SERVICE_LANGUAGE (service_id, language_id) VALUES (:service_id, :language_id)");
                foreach ($selected_language_ids as $language_id) {
                    $stmtLang->execute([
                        ':service_id' => $service_id,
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

<h1>Create a New Service</h1>

<form method="POST" action="">
    <label for="description">Description:</label><br>
    <textarea id="description" name="description" required></textarea><br><br>

    <label for="category">Category:</label><br>
    <select id="category" name="category" required>
        <?php foreach ($categories as $cat): ?>
            <option value="<?= htmlspecialchars($cat['id']) ?>"><?= htmlspecialchars($cat['name']) ?></option>
        <?php endforeach; ?>
    </select><br><br>

    <label for="price">Price (EUR):</label><br>
    <input type="number" step="0.01" id="price" name="price" min="0.01" required><br><br>

    <label for="min_delivery_time_days">Minimum Delivery Time (days):</label><br>
    <input type="number" id="min_delivery_time_days" name="min_delivery_time_days" min="0"><br><br>

    <label for="max_delivery_time_days">Maximum Delivery Time (days):</label><br>
    <input type="number" id="max_delivery_time_days" name="max_delivery_time_days" min="0"><br><br>

    <label for="language_input">Languages:</label><br>
    <input type="text" id="language_input" placeholder="Type a language..."><br><br>

    <ul id="selected_languages_list"></ul>

    <!-- Hidden field to submit selected language IDs -->
    <input type="hidden" name="selected_languages[]" id="selected_languages_ids">

    <button type="submit">Create Service</button>
</form>

<!-- Include the external JS file -->
<script>
    const availableLanguages = <?= json_encode($languages) ?>;
</script>
<script src="language_select.js" defer></script>


</body>
</html>