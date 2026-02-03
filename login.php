

<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

include "db.php";
?>

<h2>Login</h2>

<form method="POST">
    <input type="text" name="username" placeholder="Username" required><br><br>
    <input type="password" name="password" placeholder="Password" required><br><br>
    <button type="submit">Login</button>
</form>

<?php
if (isset($_POST['username'])) {

    $username = $_POST['username'];
    $password = $_POST['password'];

    // 🔐 Prepared Statement (TASK-4 MAIN POINT)
    $stmt = $conn->prepare(
        "SELECT * FROM users WHERE username = ? AND password = ?"
    );
    $stmt->execute([$username, $password]);

   if ($stmt->rowCount() == 1) {

    $_SESSION['username'] = $username;

    header("Location: dashboard.php");
    exit;
}
else {
        echo "❌ Wrong Username or Password";
    }
}
?>



