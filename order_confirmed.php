<?php
session_start();
require 'inc/functions.php';

htmlHead(pageTitle: "Order Confirmed");

if (isset($_GET['order_id'])) {

    $order_id    = intval($_GET['order_id']);
    $orders      = getObjects("order", "orderId = $order_id");
    $order       = $orders ? $orders[0] : null;
    $order_items = getObjects("orderproducts", "orderId = $order_id");

    if ($order) {
?>
    <div class="order-container">
        <h2>Order Confirmed ✓</h2>
        <h3><?php echo $order['orderDate']; ?></h3>
        <p>Your order has been confirmed. Your order number is: <strong><?php echo $order_id; ?></strong></p>
        <a href="Homepage.php" class="btn">Go back to Home</a>

        <div class="order-items-container">
            <?php
            foreach ($order_items as $order_item) {
                $product = getProduct(productId: intval($order_item['productId']));
                if ($product) {
            ?>
                <div class="order-item-card">
                    <img src="images/<?php echo $product['Gameimage']; ?>" alt="<?php echo $product['Gametitle']; ?>">
                    <h3><?php echo $product['Gametitle']; ?></h3>
                    <p class="price">&euro;<?php echo number_format($product['Gameprice'], 2); ?></p>
                    <p>Quantity: <?php echo $order_item['productQuantity']; ?></p>
                    <p>Total Price: &euro;<?php echo number_format($order_item['productQuantity'] * $product['Gameprice'], 2); ?></p>
                </div>
            <?php
                }
            }
            ?>
        </div>
    </div>
<?php
    } else {
        echo '<p>Order not found.</p>';
    }
} else {
    echo '<p>No order ID provided.</p>';
}

htmlFoot();
?>
