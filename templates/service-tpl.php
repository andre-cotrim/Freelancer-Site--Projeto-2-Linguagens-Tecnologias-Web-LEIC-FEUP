<?php

declare(strict_types=1);

require_once(__DIR__ . '/../database/db-connection.php');
require_once(__DIR__ . '/../classes/user-class.php');
require_once(__DIR__ . '/../classes/service-class.php');
require_once(__DIR__ . '/../classes/language-class.php');
require_once(__DIR__ . '/../classes/review-class.php');
?>

<?php function drawServices(array $services, int $page = 1, int $limit = 14, int $totalPages = 1): void { ?>    
    <main>
        <h2 class="services-title">Services</h2>
        <!-- No results container (used for dynamic JS rendering too) -->
        <?php if (empty($services)): ?>
            <div class="no-results">
                <h3>We couldn't find any services that match your search</h3>
                <p>Try another keyword to optimize your search.</p>
            </div>
        <?php else: ?>

            <!-- Services Grid -->
            <section class="grid" id="services-section" max-col-count="5">
                <?php foreach ($services as $service):
                    $imagePath = getImagePath($service);
                    $user = User::getUserById(getDatabase(), $service->providerId)
                ?>
                    <article class="service-card" max_col_count="5">
                      <a href="../../pages/service.php?id=<?= $service->id ?>" class="service-link">
                        <img src="<?= $imagePath ?>" alt="Image for <?= htmlspecialchars($service->description) ?>" class="service-image">
                      </a>
                                    
                      <div class="profile-row">
                        <a href="../../pages/freelancerprofile.php?id=<?= htmlspecialchars(urlencode(strval($service->providerId)))?>" class="user-profile">
                          <img src="<?= $user->profilePic ?>" alt="Image for <?= htmlspecialchars($user->bio) ?>" class="profile-pic">
                          <p class="profile-name"><strong><?= htmlspecialchars($user->name) ?></strong></p>
                        </a>
                      </div>
                                    
                      <a href="../../pages/service.php?id=<?= $service->id ?>" class="service-link">
                        <p class="service-description"><?= htmlspecialchars($service->description) ?></p>
                      </a>
                                    
                      <p>⭐ <?= number_format(Review::getAverageRating(getDatabase(), $service->id), 1) ?> (<?= count(Review::getAllForService(getDatabase(), $service->id)) ?>)</p>
                      <p><strong>Price €<?= number_format($service->price, 2) ?></strong></p>
                    </article>
                <?php endforeach; ?>
            </section>
            <div id="pagination-container">
                <?php drawPagination($page, $totalPages); ?>
            </div>
        <?php endif; ?>
    </main>
<?php } ?>


<?php function drawService(Service $service): void
{
    $provider = User::getUserById(getDatabase(), $service->providerId);
    $reviews = Review::getAllForService(getDatabase(), $service->id);

    $defaultImage = '../uploads/default_profile_pic.jpg';
    $imagePath = $defaultImage;

    if (!empty($provider->profilePic)) {
        $serverPath = __DIR__ . '/' . ltrim($provider->profilePic, '/');
        if (file_exists($serverPath)) {
            $imagePath = htmlspecialchars($provider->profilePic);
        }
    }
?>
    <link rel="stylesheet" href="../../css/service.css">
    <main class="service-page">
        <div class="top-container">
            <section class="provider-info">
                <h3><?= htmlspecialchars($provider->name) ?></h3>
                <div class="provider-profile">
                    <figure class="profile-pic-container">
                        <a href="../pages/freelancerprofile.php?id=<?= htmlspecialchars(urlencode(strval($service->providerId))) ?>" class="profile-link">
                            <img src="<?= $imagePath ?>" alt="<?= htmlspecialchars($provider->name) ?>'s profile picture" class="profile-pic">
                        </a>
                    </figure>
                    <div class="profile-details">
                        <p><strong>Username:</strong> <?= htmlspecialchars($provider->username) ?></p>
                        <p><strong>Location:</strong> <?= htmlspecialchars($provider->location) ?></p>
                        <p><strong>Bio:</strong> <?= nl2br(htmlspecialchars($provider->bio)) ?></p>
                        <p><strong>Average Rating:</strong> <?= number_format($service->avgRating, 1) ?>⭐</p>
                    </div>
                </div>
                <div class="provider-actions">
                    <a href="messages.php?contact_id=<?= htmlspecialchars(urlencode(strval($provider->id))) ?>" class="contact-btn">Contact Me</a>
                    <form action="transaction.php" method="POST" style="display:inline;">
                        <input type="hidden" name="service_id" value="<?= htmlspecialchars(strval($service->id)) ?>">
                        <button type="submit" class="buy-btn">Buy Now</button>
                    </form>
                </div>
            </section>

            <section class="service-details">
                <h2><?= htmlspecialchars($service->description) ?></h2>
                <div class="service-content">
                    <div class="service-info">
                        <p><strong>Price:</strong> $<?= number_format($service->price, 2) ?></p>
                        <p><strong>Delivery Time:</strong> <?= htmlspecialchars(strval($service->minDeliveryTimeDays)) ?> - <?= htmlspecialchars(strval($service->maxDeliveryTimeDays)) ?> days</p>
                        <p><strong>Category:</strong> <?= htmlspecialchars($service->categoryName) ?></p>
                        <p><strong>Languages:</strong> <?= htmlspecialchars(implode(', ', $service->languageNames)) ?></p>
                        <?php if ($service->imagePath): ?>
                            <p><strong>Preview:</strong><br>
                                <img src="<?= htmlspecialchars($service->imagePath) ?>" alt="Service image" class="service-image">
                            </p>
                        <?php endif; ?>
                    </div>
                </div>
            </section>
        </div>

        <section class="reviews-section">
            <h3>Reviews (<?= $service->reviewCount ?>)</h3>
            <div class="reviews-container">
                <?php
                $toShow = array_slice($reviews, 0, 3); // show max 3 reviews
                if (count($toShow) === 0): ?>
                    <p>No reviews yet.</p>
                    <?php else:
                    foreach ($toShow as $review): ?>
                        <article class="review-card">
                            <p><strong>Rating:</strong> <?= htmlspecialchars(strval($review->rating)) ?> / 5</p>
                            <p><?= nl2br(htmlspecialchars($review->comment)) ?></p>
                            <small><?= htmlspecialchars($review->created_at) ?></small>
                        </article>
                <?php endforeach;
                endif; ?>
            </div>
        </section>
    </main>
<?php } ?>


<?php

/**
 * Draw a single editable service article.
 *
 * @param Service $service
 * @return void
 */
function drawEditableService(Service $service): void
{
    // Resolve image path
    $defaultImage = '../uploads/default_service_pic.jpg';
    $imagePath = $defaultImage;

    if (!empty($service->imagePath)) {
        // Convert URL path to actual server path
        $serverPath = __DIR__ . '/' . ltrim($service->imagePath, '/');

        if (file_exists($serverPath)) {
            $imagePath = htmlspecialchars($service->imagePath);
        }
    }
?>
    <article id="available-service-<?= htmlspecialchars(strval($service->id)) ?>">
        <figure>
            <img src="<?= $imagePath ?>" alt="Image for <?= htmlspecialchars($service->description) ?>">
            <figcaption><?= htmlspecialchars($service->description, ENT_QUOTES, 'UTF-8') ?></figcaption>
        </figure>
        <p>Price: <?= htmlspecialchars(strval($service->price), ENT_QUOTES, 'UTF-8') ?></p>
        <p>Languages:
            <?php foreach ($service->languageNames as $language): ?>
                <?= htmlspecialchars($language, ENT_QUOTES, 'UTF-8') ?>
            <?php endforeach; ?>
        </p>
        <div class="service-buttons">
            <form action="edit-service.php" method="get">
                <input type="hidden" name="id" value="<?= htmlspecialchars(strval($service->id)) ?>">
                <button type="submit">Edit</button>
            </form>
            <button class="delete-service-btn" data-service-id="<?= htmlspecialchars(strval($service->id)) ?>">Delete</button>
        </div>
    </article>
<?php } ?>

<?php
/**
 * Draw all editable services.
 *
 * @param Service[] $services
 * @return void
 */
function drawEditableServices(array $services): void
{
    if (empty($services)) {
        echo '<div class="no-results"> <h3>We did not find any requests.</h3></div>';
        return;
    }
    echo '<section class="grid">';
    foreach ($services as $service) {
        drawEditableService($service);
    }
    echo '</section> <script src="../javascript/my-services.js" defer></script>';
}
?>

<?php
require_once(__DIR__ . '/../classes/category-class.php');
/**
 * Displays the service edit form
 * 
 * @param Service $service Service data
 * @param array $categories All available categories
 * @param array $languages All available languages
 * @param array $serviceLanguages Languages associated with this service
 */
function drawEditServiceForm(PDO $db, Service $service): void
{
    // Resolve image path
    $defaultImage = '../uploads/default_service_pic.jpg';
    $imagePath = $defaultImage;

    if (!empty($service->imagePath)) {
        // Convert URL path to actual server path
        $serverPath = __DIR__ . '/' . ltrim($service->imagePath, '/');

        if (file_exists($serverPath)) {
            $imagePath = htmlspecialchars($service->imagePath);
        }
    }
    $serviceLanguages = $service->languageIds;
    $languages = Language::getAllLanguages($db);
    $categories = Category::getCategories($db);
?>
    <main>
        <h1>Edit Service</h1>
        <form class="service-form">
            <div class="image-upload-group">
                <!-- preview -->
                <img id="servicePhotoPreview"
                    src="<?= $imagePath ?>"
                    alt="Service Photo">

                <!-- controls -->
                <div class="image-controls">
                    <!-- custom file-picker button -->
                    <label for="servicePhotoInput" class="file-upload-btn" id="chooseServiceImage">Choose Image</label>

                    <!-- delete button (original id kept) -->
                    <button type="button" id="deleteServicePhotoBtn">Delete Image</button>
                </div>

                <!-- real file input (visually hidden, still fully accessible) -->
                <input type="file" id="servicePhotoInput" accept="image/*">
            </div>
        </form>

        <form id="editServiceForm" method="POST" data-service-id="<?= htmlspecialchars(strval($service->id)) ?>" class="service-form">
            <label for="description">Description:</label><br>
            <textarea id="description" name="description" required><?= htmlspecialchars($service->description ?? '') ?></textarea><br><br>

            <label for="category">Category:</label><br>
            <select id="category" name="category" required>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= htmlspecialchars(strval($cat->id)) ?>" <?= ($service->category == $cat->id) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($cat->name) ?>
                    </option>
                <?php endforeach; ?>
            </select><br><br>

            <label for="price">Price (EUR):</label><br>
            <input type="number" step="0.01" id="price" name="price" min="0.01"
                value="<?= htmlspecialchars(strval($service->price) ?? '') ?>" required><br><br>

            <label for="min_delivery_time_days">Minimum Delivery Time (days):</label><br>
            <input type="number" id="min_delivery_time_days" name="min_delivery_time_days" min="0"
                value="<?= htmlspecialchars(strval($service->minDeliveryTimeDays) ?? '') ?>"><br><br>

            <label for="max_delivery_time_days">Maximum Delivery Time (days):</label><br>
            <input type="number" id="max_delivery_time_days" name="max_delivery_time_days" min="0"
                value="<?= htmlspecialchars(strval($service->maxDeliveryTimeDays) ?? '') ?>"><br><br>

            <label for="language_input">Languages:</label><br>
            <input type="text" id="language_input" placeholder="Type a language..."><br><br>

            <ul id="selected_languages_list">
                <?php foreach ($service->languageIds as $i => $lang_id): ?>
                    <li data-id="<?= htmlspecialchars(strval($lang_id)) ?>">
                        <?= htmlspecialchars($service->languageNames[$i]) ?>
                    </li>
                <?php endforeach; ?>
            </ul>

            <input type="hidden" name="selected_languages[]" id="selected_languages_ids">
            <button type="submit">Save Service</button>
        </form>
    </main>

    <script>
        const availableLanguages = <?= json_encode($languages, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
        const initialLanguages = <?= json_encode($serviceLanguages, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
        defer
    </script>
    <script src="../javascript/language_select.js" defer></script>
    <script src="../javascript/edit-service.js" defer></script>
<?php
} ?>

<?php
/**
 * Renders the service creation form
 */
function drawNewServiceForm(PDO $db): void
{
    $categories = Category::getCategories($db);
    $languages = Language::getAllLanguages($db);
?>
    <main>
        <h1>Create a New Service</h1>

        <form class="service-form">
            <div class="image-upload-group">
                <!-- preview -->
                <img id="servicePhotoPreview"
                    src="../uploads/default_service_pic.jpg"
                    alt="Service Photo">

                <!-- controls -->
                <div class="image-controls">
                    <!-- custom file-picker button -->
                    <label for="servicePhotoInput" class="file-upload-btn" id="chooseServiceImage">Choose Image</label>

                    <!-- delete button (original id kept) -->
                    <button type="button" id="deleteServicePhotoBtn">Delete Image</button>
                </div>

                <!-- real file input (visually hidden, still fully accessible) -->
                <input type="file" id="servicePhotoInput" accept="image/*">
            </div>
        </form>

        <form method="POST" id="newServiceForm" class="service-form">
            <label for="description">Description:</label><br>
            <textarea id="description" name="description" required></textarea><br><br>

            <label for="category">Category:</label><br>
            <select id="category" name="category" required>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= htmlspecialchars(strval($cat->id)) ?>"><?= htmlspecialchars($cat->name) ?></option>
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

            <input type="hidden" name="selected_languages[]" id="selected_languages_ids">

            <button type="submit">Create Service</button>
        </form>
    </main>
    <?php $serviceLanguages = []; ?>
    <script>
        const availableLanguages = <?= json_encode($languages, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
        const initialLanguages = <?= json_encode($serviceLanguages, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
        defer
    </script>
    <script src="../javascript/language_select.js" defer></script>
    <script src="../javascript/new-service.js" defer></script>
<?php } ?>

<?php
function drawPagination(int $page, int $totalPages): void
{
    if ($totalPages > 1): ?>
        <nav class="pagination">
            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <button
                    type="button"
                    class="pagination-button<?= $i === $page ? ' active' : '' ?>"
                    data-page="<?= $i ?>"
                    style="margin: 0 4px;"
                >
                    <?= $i ?>
                </button>
            <?php endfor; ?>
        </nav>
<?php
    endif;
}
?>