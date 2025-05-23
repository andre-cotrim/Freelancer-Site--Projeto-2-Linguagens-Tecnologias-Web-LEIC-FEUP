<?php

declare(strict_types=1);

require_once(__DIR__ . '/../classes/order-class.php');
require_once(__DIR__ . '/../classes/service-class.php');
require_once(__DIR__ . '/../database/db-connection.php');

function drawReviewForm(Service $service, Order $order): void
{ ?>
    <link rel="stylesheet" href="../css/review.css">
    <main>
        <section id="review-form">
            <h2>Leave a Review for: <?= htmlspecialchars($service->providerName) ?></h2>
            <form method="post" action="../api/submit-review.php">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">
                <input type="hidden" name="order_id" value="<?= $order->id ?>">
                <input type="hidden" name="service_id" value="<?= $order->serviceId ?>">
                <input type="hidden" name="user_id" value="<?= $_SESSION['user_id'] ?? 0 ?>">

                <label for="rating">Rating (1 to 5):</label><br>
                <select name="rating" id="rating" required>
                    <?php for ($i = 1; $i <= 5; $i++): ?>
                        <option value="<?= $i ?>"><?= $i ?></option>
                    <?php endfor; ?>
                </select><br><br>

                <label for="comment">Comment:</label><br>
                <textarea name="comment" id="comment" rows="4" cols="50" required></textarea><br><br>

                <button type="submit">Submit Review</button>
            </form>
        </section>
    </main>
<?php
}
?>