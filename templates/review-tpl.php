<?php

declare(strict_types=1);

require_once(__DIR__ . '/../classes/order-class.php');
require_once(__DIR__ . '/../classes/service-class.php');
require_once(__DIR__ . '/../database/db-connection.php');
require_once(__DIR__ . '/../functions/encode.php');

function drawReviewForm(Service $service, Order $order): void
{ ?>
    <main>
        <section id="review-form">
            <h2>Leave a Review for: <?= encode($service->providerName) ?></h2>
            <form method="post" action="../api/submit-review.php">
                <input type="hidden" name="csrf_token" value="<?= encode($_SESSION['csrf_token']) ?>">
                <input type="hidden" name="order_id" value="<?= $order->id ?>">
                <input type="hidden" name="service_id" value="<?= $order->serviceId ?>">

                <label for="rating">Rating (1 to 5):</label><br>
                <select name="rating" id="rating" required>
                    <?php for ($i = 1; $i <= 5; $i++): ?>
                        <option value="<?= $i ?>"><?= $i ?></option>
                    <?php endfor; ?>
                </select><br><br>

                <label for="comment">Comment:</label><br>
                <textarea name="comment" id="comment" rows="4" cols="50" maxlength="200" required></textarea><br><br>

                <button type="submit">Submit Review</button>
            </form>
        </section>
    </main>
<?php
}
?>