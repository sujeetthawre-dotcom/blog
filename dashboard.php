<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}
?>

<h2>Welcome, <?php echo $_SESSION['username']; ?> 🎉</h2>
<br><br>
<a href="add_post.php">➕ Add New Post</a><br><br>
<a href="view_posts.php">📄 View Posts</a>

<a href="logout.php">Logout</a>
