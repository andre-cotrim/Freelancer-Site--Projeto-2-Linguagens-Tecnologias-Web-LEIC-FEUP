<?php

declare(strict_types=1);

require_once(__DIR__ . '/../database/db-connection.php');
require_once(__DIR__ . '/../classes/service-class.php');
require_once(__DIR__ . '/../classes/language-class.php');

$db = getDatabase();
$serviceId = (int)($_POST['service_id'] ?? 0);

$service = Service::getService($db, $serviceId);
if (!$service) {
    echo "<p>Service not found.</p>";
    return;
}

function drawTransactionForm(): void
{
    global $service;

    $defaultImage = '../uploads/default_service_pic.jpg';
    $imagePath = $defaultImage;
    $serverPath = '';  // initialize variable

    if (!empty($service->imagePath)) {
        $serverPath = __DIR__ . '/' . ltrim($service->imagePath, '/');
        if (file_exists($serverPath)) {
            $imagePath = htmlspecialchars($service->imagePath);
        }
    }
?>
    <link rel="stylesheet" href="../../css/transaction.css">
    <main>
        <h2>Confirm Purchase</h2>
        <div>
            <img src="<?= htmlspecialchars($imagePath) ?>" alt="Service Image" style="max-width:200px;">
            <p><strong>Service:</strong> <?= htmlspecialchars($service->description) ?></p>
        </div>
        <form method="post" action="../api/create-order.php">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">
            <input type="hidden" name="service_id" value="<?= $service->id ?>">

            <label for="service_language">Select Language:</label><br>
            <select id="service_language" name="service_language" required>
                <?php foreach ($service->languageIds as $index => $langId): ?>
                    <option value="<?= (int)$langId ?>">
                        <?= htmlspecialchars($service->languageNames[$index]) ?>
                    </option>
                <?php endforeach; ?>
            </select><br><br>

            <label for="comment">Additional Comments (optional):</label><br>
            <textarea id="comment" name="comment" rows="4" cols="50"></textarea><br><br>

            <label for="price_slider">Adjust Price (0 to <?= $service->price ?>):</label><br>
            <input type="range" id="price_slider" name="price_slider" min="0" max="<?= $service->price ?>" value="<?= $service->price ?>" oninput="document.getElementById('slider_value').innerText = this.value">
            <span id="slider_value"><?= $service->price ?></span><br><br>

            <button type="submit" name="submit">Confirm Purchase</button>
        </form>
    </main>
<?php } ?>