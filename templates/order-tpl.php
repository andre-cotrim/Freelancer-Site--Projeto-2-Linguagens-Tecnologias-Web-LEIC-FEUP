<?php

declare(strict_types=1);

session_start();

require_once(__DIR__ . '/../classes/order-class.php');
require_once(__DIR__ . '/../classes/service-class.php');
require_once(__DIR__ . '/../classes/review-class.php');
require_once(__DIR__ . '/../database/db-connection.php');
?>

<?php
function drawOrder(Order $order): void
{
    $db = getDatabase();
    $status = $order->status;
    $service = Service::getService($db, $order->serviceId);

    $articleId = match ($status) {
        0 => 'pending-order',
        1 => 'open-order',
        2 => 'completed-order',
        default => 'order'
    };
?>
    <article class="order" id="<?php echo htmlspecialchars(strval($articleId)); ?>" data-order-id="<?= htmlspecialchars(strval($order->id)) ?>" data-client-id="<?= htmlspecialchars(strval($order->buyerId)) ?>">
        <figure>
            <img
                src="<?= $order->imagePath ? htmlspecialchars($order->imagePath) : '../uploads/default_service_pic.jpg' ?>"
                alt="Order Image">
            <figcaption><?php echo htmlspecialchars($order->serviceDescription ?? '', ENT_QUOTES, 'UTF-8'); ?></figcaption>
        </figure>
        <p><strong>Language:</strong> <?php echo htmlspecialchars($order->languageName ?? '', ENT_QUOTES, 'UTF-8'); ?></p>
        <p><strong>Price:</strong> €<?php echo htmlspecialchars(strval($order->negotiatedPrice)); ?> (<?php echo htmlspecialchars(strval($service->price - $order->negotiatedPrice)); ?>€ below the normal price)</p>
        <p><strong>Placed by:</strong> <?= $order->buyerName ? htmlspecialchars($order->buyerName) : "Not available" ?></p>
        <?php if ($status === 2 && !(User::isFreelancer($db, $_SESSION['user_id']))): // Completed
            if (!Review::hasReviewForOrder($db, $order->id)): ?>
                <form method="get" action="../pages/review.php">
                    <input type="hidden" name="order_id" value="<?= $order->id ?>">
                    <button type="submit">Leave Review</button>
                </form>
            <?php
            else: ?>
                <br>
                <p><em>Review submitted</em></p>
        <?php
            endif;
        endif; ?>
    </article>
<?php
}
?>


<?php
function renderOrderSections(array $pendingOrders, array $openOrders, array $completedOrders): void
{
    if (!empty($pendingOrders)) : ?>
        <div class="accordion-item">
            <button class="accordion-header">My Pending Orders</button>
            <section class="accordion-content grid" id="pending-orders">
                <?php foreach ($pendingOrders as $order) :
                    drawOrder($order);
                endforeach; ?>
            </section>
        </div>
    <?php endif;

    if (!empty($openOrders)) : ?>
        <div class="accordion-item">
            <button class="accordion-header">My Open Orders</button>
            <section class="accordion-content grid" id="open-orders">
                <?php foreach ($openOrders as $order) :
                    drawOrder($order);
                endforeach; ?>
            </section>
        </div>
    <?php endif;

    if (!empty($completedOrders)) : ?>
        <div class="accordion-item">
            <button class="accordion-header">My Completed Orders</button>
            <section class="accordion-content grid" id="completed-orders">
                <?php foreach ($completedOrders as $order) :
                    drawOrder($order);
                endforeach; ?>
            </section>
        </div>
    <?php endif;

    if (
        empty($pendingOrders) &&
        empty($openOrders) &&
        empty($completedOrders)
    ) : ?>
        <section id="no-orders">
            <p>No orders yet.</p>
        </section>
<?php endif;
}
?>