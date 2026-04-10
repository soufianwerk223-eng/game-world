<?php
session_start();
require 'inc/functions.php';

if (!isset($_SESSION['shoppingCart'])) {
    $_SESSION['shoppingCart'] = [];
}

htmlHead(pageTitle: "Products");
?>

<div class="products-center">
    <h1>Our Games</h1>
    <div class="games-list">
        <?php displayGamesByCategory(); ?>
    </div>
</div>

<?php htmlFoot(); ?>
