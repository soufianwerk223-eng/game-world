<?php
session_start();
require 'inc/functions.php';

if (!isset($_SESSION['shoppingCart'])) {
    $_SESSION['shoppingCart'] = [];
}

htmlHead(pageTitle: "Product Details");
displayProduct();
htmlFoot();
?>
