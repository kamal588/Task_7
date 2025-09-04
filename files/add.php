<?php
require_once '../connect/db.php' ;

if($_SERVER['REQUEST_METHOD']==='POST'){
    $name=$_POST['name'];
    $age=$_POST['age'];
    $query="INSERT INTO students (name,age) VALUES ('$name','$age')";
    if(mysqli_query($conn,$query)){
        echo "user $name added";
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
        <input type="text" name="name" required placeholder="enter your name....">
        <input type="number" name="age" placeholder="enter your age....">
        <button type="submit">Submit</button>
    </form>
</body>
</html>