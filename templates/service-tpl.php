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
            <?php drawServiceGrid($services, 5); ?>
            <div id="pagination-container">
                <?php drawPagination($page, $totalPages); ?>
            </div>
        <?php endif; ?>
    </main>
<?php } ?>


<?php function drawService(array $services, Service $service): void
{
    $provider = User::getUserById(getDatabase(), $service->providerId);
    $languages = formatLanguages($service->languageNames);
    $imagePath = getImagePath($provider->profilePic);
?>
    <main class="service-page">
        <aside class="service-details">
            <p>Get your personalized <?=$service->categoryName?> for <strong>€<?= number_format($service->price, 2) ?></strong></p>
            <p>🕒<?= htmlspecialchars(strval($service->minDeliveryTimeDays))?>-day delivery time</p>
            <form action="transaction.php" method="POST">
                <input type="hidden" name="service_id" value="<?= htmlspecialchars(strval($service->id)) ?>">
                <button type="submit" class="buy-btn">Buy Now</button>
            </form>
        </aside>
        <div class="service-layout">
            <section class="provider-info">
                <h1><?= htmlspecialchars($service->description) ?></h1>
                <div class="provider-profile">
                    <a href="../pages/freelancerprofile.php?id=<?= htmlspecialchars(urlencode(strval($service->providerId))) ?>" class="profile-link">
                        <img src="<?= $imagePath ?>" alt="<?= htmlspecialchars($provider->name) ?>'s profile picture" class="big-profile-pic">
                    </a>
                    <div class="profile-details">
                        <h2><?= htmlspecialchars($provider->username) ?></h2>
                        <p><strong><?= renderStarRating($service->avgRating)?> (<?=$service->reviewCount?>)</strong></p>
                        <em>📍<?= htmlspecialchars($provider->location) ?> 💬<?= $languages?></em>
                        <em><?= $service->servicesDone?> orders completed</em>
                        <a href="messages.php?contact_id=<?= htmlspecialchars(urlencode(strval($provider->id))) ?>" class="button">Contact Me</a>
                    </div>
                </div>
                <div class="bio-info">
                    <p><?= $provider->bio?></p>
                </div>
            </section>
            <h4>Some Other Services Featured by <?=$provider->name?></h4>
            <?php drawServiceGrid($services, 4) ?>
            <?php drawServiceReviews($service) ?>
        </div>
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
    $imagePath = getImagePath($service->imagePath);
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
        echo '<div class="no-results"> <h3>We did not find any services.</h3></div>';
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
    $imagePath = getImagePath($service->imagePath);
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

<?php function drawServiceGrid(array $services, int $max_col_count) { ?>
    <section class="grid" id="services-section" max-col-count=<?=strval($max_col_count)?>>
        <?php foreach ($services as $s):
            $serviceImage = getImagePath($s->imagePath);
            $provider = User::getUserById(getDatabase(), $s->providerId);
            $profileImage = getImagePath($provider->profilePic);
        ?>
            <article class="service-card">
              <a href="../../pages/service.php?id=<?= $s->id ?>" class="service-link">
                <img src="<?= $serviceImage ?>" alt="Image for <?= htmlspecialchars($s->description) ?>" class="service-image">
              </a>

              <div class="profile-row">
                <a href="../../pages/freelancerprofile.php?id=<?= htmlspecialchars(urlencode(strval($s->providerId))) ?>" class="user-profile">
                  <img src="<?= $profileImage ?>" alt="Image for <?= htmlspecialchars($provider->bio) ?>" class="profile-pic">
                  <p class="profile-name"><strong><?= htmlspecialchars($provider->name) ?></strong></p>
                </a>
              </div>

              <a href="../../pages/service.php?id=<?= $s->id ?>" class="service-link">
                <p class="service-description"><?= htmlspecialchars($s->description) ?></p>
              </a>

              <p><?= renderStarRating($s->avgRating); number_format($s->avgRating, 1) ?> (<?= $s->reviewCount ?>)</p>
              <p><strong>Price €<?= number_format($s->price, 2) ?></strong></p>
            </article>
        <?php endforeach; ?>
    </section>
<?php } ?>

<?php function drawServiceReviews(Service $service) { 
    $db = getDatabase();
    $reviews = Review::getAllForService($db, $service->id);
    $provider = User::getUserById($db, $service->providerId);
?>
    <scrypt>
    <section class="reviews-section">
        <h3>Reviews (<?= $service->reviewCount ?>)</h3>
        <div class="reviews-container" id="reviews-container">
            <?php if (count($reviews) == 0 ) { ?>
                <div class="no-results">
                    <p><?= $provider->name?>'s Service Hasn't Been Reviewed</p>
                </div>
            <?php } ?>

            <?php
            foreach ($reviews as $index => $review): 
                $reviewer = User::getUserById($db, $review->user_id);
                $image = getImagePath($reviewer->profilePic);
                $isHidden = $index >= 3 ? 'hidden-review' : ''; // Hide if index >= 3
            ?>
                <article class="review-card <?= $isHidden ?>">
                  <div class="review-header">
                    <img src="<?= $image ?>" alt="Image for <?= htmlspecialchars($reviewer->bio) ?>" class="profile-pic">
                    <div>
                      <p class="reviewer-name"><?= htmlspecialchars($reviewer->name) ?></p>
                      <p class="reviewer-location"><?= htmlspecialchars($reviewer->location) ?></p>
                    </div>
                  </div>

                  <div class="review-rating">
                    <span><?= renderStarRating($review->rating) ?></span>
                  </div>

                  <p class="review-comment"><?= nl2br(htmlspecialchars($review->comment)) ?></p>

                  <div class="review-footer">
                    <span class="review-date">· <?= date('F j, Y', strtotime($review->created_at)) ?></span>
                  </div>
                </article>
            <?php endforeach; ?>
        </div>

        <?php if (count($reviews) > 3): ?>
            <div class="review-buttons">
                <button id="show-more-btn">Show more</button>
                <button id="show-less-btn" style="display:none;">Show less</button>
            </div>
        <?php endif; ?>
    </section>
    <script src="..\javascript\load-reviews.js" defer></script>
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

<?php function formatLanguages(array $languages, int $maxToShow = 4): string {
    $count = count($languages);
    if ($count === 0) {
        return 'I speak no languages.';
    }
    
    $toShow = array_slice($languages, 0, $maxToShow);
    
    if (count($toShow) > 1) {
        $last = array_pop($toShow);
        $result = 'I speak ' . htmlspecialchars(implode(', ', $toShow)) . ' and ' . htmlspecialchars($last);
    } else {
        $result = 'I speak ' . htmlspecialchars($toShow[0]);
    }
    
    if ($count > $maxToShow) {
        $result .= ' + more';
    }
    
    return $result;
} ?>

<?php function renderStarRating(?float $rating) {
    if ($rating === null) $rating = 0;
    $fullStars = floor($rating);
    $halfStars =  round($rating - $fullStars);
    $emptyStars = 5 - $fullStars - $halfStars;

    $stars = '';
    for ($i = 0; $i < $fullStars; $i++) {
        $stars .= '★';
    }
    for ($i = 0; $i < $halfStars; $i++) {
        $stars .= '⯪';
    }
    for ($i = 0; $i < $emptyStars; $i++) {
        $stars .= '☆';
    }

    return $stars . ' ' . number_format($rating, 1);
} ?>