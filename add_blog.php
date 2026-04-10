<?php 
require 'inc/functions.php';
htmlHead("Add New Post"); 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $conn = connectDatabase();
    
    // 1. Grab the data from the form
    $title = $conn->real_escape_string($_POST['title']);
    $author = $conn->real_escape_string($_POST['author']);
    $cat_id = intval($_POST['category_id']);
    $content = $conn->real_escape_string($_POST['content']);

    // 2. Insert into your database
    $sql = "INSERT INTO blog_posts (title, author, category_id, content) 
            VALUES ('$title', '$author', $cat_id, '$content')";

    if ($conn->query($sql)) {
        echo "<script>alert('Post saved!'); window.location.href='blog.php';</script>";
    } else {
        echo "Error: " . $conn->error;
    }
    $conn->close();
}
?>

<div class="form-box">
    <h2>Share your thoughts</h2>
    <form method="POST">
        <input type="text" name="title" placeholder="Post Title" required>
        <input type="text" name="author" placeholder="Your Name" required>
        
        <select name="category_id" required>
            <option value="">Select Category</option>
            <?php
            $categories = getObjects("blog_categories");
            foreach ($categories as $cat) {
                echo '<option value="'.$cat['id'].'">'.$cat['name'].'</option>';
            }
            ?>
        </select>

        <textarea name="content" placeholder="What is on your mind?" required></textarea>
        <button type="submit" class="btn">Submit Post</button>
    </form>
</div>

<?php htmlFoot(); ?>