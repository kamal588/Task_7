<?php 

require_once '../connect/db.php' ;

if($_SERVER['REQUEST_METHOD']==='POST'){
    $id=$_POST['id'];
    $name=$_POST['name'];
    $query="UPDATE students SET name='$name' WHERE id=$id " ;
    if (mysqli_query($conn, $query)) {
        if (mysqli_affected_rows($conn) > 0) {
            echo "user with id $id updated";
        } else {
            echo "not found";
        }
    } else {
        echo "error" ;
    }

}else{
    '';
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
        <input type="number" name="id" placeholder="enter your id..">
        <input type="text" name="name"  placeholder="enter your name...">
        <button>Update</button>
    </form>
</body>