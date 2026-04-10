<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
  <?php
    include 'functions.php';
    htmlHead();
    ?>

    <h1>Welcome to Gameworld</h1>
    <div class="games-container">
        <?php displayCategories(); ?>
    </div>
</body>
</html>