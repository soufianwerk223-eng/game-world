<?php
require 'inc/functions.php';
htmlHead("Blog");
?>

<div class="blog-container">
    <h1>Blog</h1>

    <div class="blog-layout">
        <aside class="blog-sidebar">
            <h3>Categories</h3>
            <div class="category-list">
                <a href="blog.php" class="category-link">All Posts</a>
                <?php displayBlogCategories(); ?>
            </div>
            
            <div class="admin-actions">
                <a href="add_blog.php" class="btn">Create New Post</a>
            </div>
        </aside>

        <section class="blog-content">
            <?php displayBlogPosts(); ?>
        </section>
    </div>
</div>

<?php htmlFoot(); ?>