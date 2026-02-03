<?php
include "db.php";
$data = $conn->query("SELECT * FROM posts");
?>

<h2>All Posts</h2>

<?php while ($row = $data->fetch()) { ?>
    <h3><?php echo $row['title']; ?></h3>
    <p><?php echo $row['content']; ?></p>
    <hr>
<?php } ?>
