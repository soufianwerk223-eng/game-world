<?php
// start or resume a session
session_start();
// get the functions
require 'inc/functions.php';
// grab a cart if not yet done
if (!isset($_SESSION['shoppingCart'])) {
    $_SESSION['shoppingCart'] = [];
}
// when posted from productDetail.php
// then add item to the shoppingCart array (productId => productQuantity)
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $_SESSION['shoppingCart'][$_POST['productId']] = $_POST['productQuantity'];
    $_SESSION['message'] = "Product added to the cart.";
}
// then, when the productId and the productQuantity are added to the shoppingCart
// reload | redirect the browser to checkout.php
// there the shoppingCart array will be displayed
header(header: "location:checkout.php");
exit;
?>
