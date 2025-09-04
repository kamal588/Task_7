<?php

session_start();
require_once '../connect/db.php' ;


if($_SERVER['REQUEST_METHOD']==='POST'){
    $username=$_POST['username'];
    $password=$_POST['password'];

    $query="SELECT * FROM users WHERE username='$username'";
    $result=mysqli_query($conn,$query);
    $user=mysqli_fetch_assoc($result);

    if($user && password_verify($password,$user['password'])){
        $_SESSION['user_id']=$user['id'];
        $_SESSION['username']=$user['username'];
        $_SESSION['is_admin']=$user['is_admin'];
        echo 'Done';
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
    <form method="post">
    <input type="text" name="username" required placeholder="enter your name....">
    <input type="password" name="password" required placeholder="enter your password...">
    <button type="submit">Submit</button>
</form>
</body>
</html>