<?php
session_start();
require("inc/functions.php");

htmlHead("Contact Us");
?>

<h1>Contact Us</h1>

<form method="POST" action="contact.php">
    <label>Name:</label>
    <input type="text" name="name" required><br><br>
    
    <label>Email Address:</label>
    <input type="email" name="email" required><br><br>
    
    <label>Question:</label>
    <textarea name="question" rows="6" required></textarea><br><br>
    
    <button type="submit">Send</button>
</form>

<?php htmlFoot(); ?>
