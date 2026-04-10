<?php
// start or resume a session
session_start();
// get the functions
require 'inc/functions.php';
// grab a cart if not yet done
if (!isset($_SESSION['shoppingCart'])) {
    $_SESSION['shoppingCart'] = [];
}
// display header with nav
htmlHead(pageTitle: "Shopping Cart");

// show message if set (e.g. after adding product or placing order)
if (isset($_SESSION['message'])) {
    echo '<p class="message">' . $_SESSION['message'] . '</p>';
    unset($_SESSION['message']);
}

// display the shoppingCart
displayShoppingCart();
// display footer
htmlFoot();
?>
