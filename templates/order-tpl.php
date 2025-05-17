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
        3 => 'cancelled-order',
        default => 'order'
    };

    ?>
    <article id="<?php echo $articleId; ?>" data-order-id="<?= (int)$order->id ?>">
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
function renderOrderSections(array $pendingOrders, array $openOrders, array $completedOrders, array $cancelledOrders): void {
    if (!empty($pendingOrders)) : ?>
        <h2>My Pending Orders</h2>
        <section class="grid" id="pending-orders">
            <?php foreach ($pendingOrders as $order) :
                drawOrder($order);
            endforeach; ?>
        </section>
    <?php endif;

    if (!empty($openOrders)) : ?>
        <h2>My Open Orders</h2>
        <section class="grid" id="open-orders">
            <?php foreach ($openOrders as $order) :
                drawOrder($order);
            endforeach; ?>
        </section>
    <?php endif;

    if (!empty($completedOrders)) : ?>
        <h2>My Completed Orders</h2>
        <section class="grid" id="completed-orders">
            <?php foreach ($completedOrders as $order) :
                drawOrder($order);
            endforeach; ?>
        </section>
    <?php endif;

    if (!empty($cancelledOrders)) : ?>
        <h2>My Cancelled Orders</h2>
        <section class="grid" id="cancelled-orders">
            <?php foreach ($cancelledOrders as $order) :
                drawOrder($order);
            endforeach; ?>
        </section>
    <?php endif;

    if (
        empty($pendingOrders) &&
        empty($openOrders) &&
        empty($completedOrders) &&
        empty($cancelledOrders)
    ) : ?>
        <section id="no-orders">
            <p>No orders yet.</p>
        </section>
    <?php endif;
}
?>
