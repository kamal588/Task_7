

<?php
require_once '../connect/db.php' ;


if($_SERVER['REQUEST_METHOD']==='POST'){
    $username=$_POST['username'];
    $password=password_hash($_POST['password'],PASSWORD_DEFAULT);
    $is_admin=isset($_POST['is_admin']) ? 1:0;
    $query="INSERT INTO users (username,password,is_admin) VALUES ('$username','$password',$is_admin)";
    if(mysqli_query($conn,$query)){
        echo "user $username register" ;
    }else{
        echo "error" ;
    }
}
?>






<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="" method="post">
        <input type="text" name="username" required placeholder="enter your name...">
        <input type="password" name="password" required placeholder="enter your password">
        <input type="checkbox" name="is_admin">
        <button type="submit">Submit</button>
    </form>
</body>
</html>