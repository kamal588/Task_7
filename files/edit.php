<?php
session_start();
require_once '../connect/db.php' ;
if (!isset($_SESSION['user_id'])) {
    die("يجب تسجيل الدخول أولاً.");
}

$id = $_SESSION['user_id'];


$sql = "SELECT * FROM users WHERE id=$id";
$result = mysqli_query($conn, $sql);
$user = mysqli_fetch_assoc($result);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = !empty($_POST['password']) ? password_hash($_POST['password'], PASSWORD_DEFAULT) : $user['password'];
    $sql = "UPDATE users SET username='$username', password='$password' WHERE id=$id";
    if (mysqli_query($conn, $sql)) {
        echo "تم تعديل البيانات.";
    } else {
        echo "خطأ: " . mysqli_error($conn);
    }
}
?>
<form method="post">
     <input type="text" name="username" value="<?= $user['username'] ?>" required>
    <input type="password" name="password" placeholder="enter the new password..">
    <button type="submit">Edit</button>
</form>