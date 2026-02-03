<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}
include "db.php";
?>

<h2>Add New Post</h2>

<form method="POST">
    <input type="text" name="title" placeholder="Post Title" required><br><br>
    <textarea name="content" placeholder="Post Content" required></textarea><br><br>
    <button type="submit" name="save">Save Post</button>
</form>

<?php
if (isset($_POST['save'])) {

    $title = $_POST['title'];
    $content = $_POST['content'];

    $stmt = $conn->prepare(
        "INSERT INTO posts (title, content) VALUES (?, ?)"
    );
    $stmt->execute([$title, $content]);

    echo "✅ Post Added Successfully";
}
?>
