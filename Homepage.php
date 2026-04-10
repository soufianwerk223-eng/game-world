<?php
session_start();
require 'inc/functions.php';

if (!isset($_SESSION['shoppingCart'])) {
    $_SESSION['shoppingCart'] = [];
}

htmlHead(pageTitle: "Home");
?>

<img class="background-img" src="images/background3.PNG" alt="Banner">

<div class="welcome-text">
    <h1>Welcome to GameWorld!</h1>
    <p>Your ultimate gaming destination</p>
</div>

<h2>Popular Games</h2>
<div class="game-container">
    <?php
    $games = getObjects("games");
    $games = array_slice($games, 0, 4);

    foreach ($games as $game) {
        echo '
        <div class="game-card">
            <a href="productDetails.php?productId=' . $game['Gameid'] . '" style="text-decoration:none; color:inherit;">
                <img src="images/' . $game['Gameimage'] . '" alt="' . $game['Gametitle'] . '">
                <h3 class="game-title">' . $game['Gametitle'] . '</h3>
                <p class="game-price">&euro;' . number_format($game['Gameprice'], 2) . '</p>
            </a>
        </div>';
    }
    ?>
</div>

<h2>Categories</h2>
<div class="category-container">
    <?php displayCategories(); ?>
</div>

<?php htmlFoot(); ?>
