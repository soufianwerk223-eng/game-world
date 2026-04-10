<?php
// start or resume the session
session_start();
// get the functions
require 'inc/functions.php';

// this file is also used to empty the shoppingCart array from the session!
if (isset($_POST['emptyShoppingCart'])) {
    // clear the index shoppingCart from the $_SESSION array
    unset($_SESSION['shoppingCart']);
    // redirect to checkout.php
    header("location:checkout.php");
    exit;
}

// place order
if (isset($_POST['placeOrder'])) {
    ConfirmOrder();
}

// fallback redirect
header("location:checkout.php");
exit;
?>
