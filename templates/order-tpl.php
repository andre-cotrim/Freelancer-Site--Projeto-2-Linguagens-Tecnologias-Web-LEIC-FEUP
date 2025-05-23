<?php 
declare(strict_types = 1); 

require_once(__DIR__ . '/../classes/order-class.php');
?>

<?php
function drawOrder(Order $order): void {
    $status = $order->status;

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
          alt="Order Image"
        >
        <figcaption><?php echo htmlspecialchars($order->serviceDescription ?? '', ENT_QUOTES, 'UTF-8'); ?></figcaption>
      </figure>
      <p>Language: <?php echo htmlspecialchars($order->languageName ?? '', ENT_QUOTES, 'UTF-8'); ?></p>
    </article>
    <?php
}
?>

<?php
function renderOrderSections(array $pendingOrders, array $openOrders, array $completedOrders): void {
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
