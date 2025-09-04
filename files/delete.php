<?php

require_once '../connect/db.php' ;

if($_SERVER['REQUEST_METHOD']==="POST"){
    $id=$_POST['id'];
    $query="DELETE FROM students WHERE id=$id" ;
        if(mysqli_query($conn,$query)){
            if(mysqli_affected_rows($conn) > 0){
                echo "the student with id $id deleted" ;
            }else{
                echo "not found";
            }
        }else{
            echo "error";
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

        <input type="number" name="id" required placeholder="enter your id">
        <button >Delete</button>

    </form>
</body>
</html>