<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
        $servername="localhost";
        $username="root";
        $password="1Zeeshan!";

        $con= new mysqli($servername,$username,$password);

        if($con->connect_error){
            die("connection fialed ". $con->connect_error());
        }
        
        $sql="CREATE DATABASE employee";
        if($con->query($sql)===TRUE){
            
            echo "database created succesfully ";
        }
        else{
            echo "error creasting a database".$con->error;
        }

        $con->close();
    ?>
</body>
</html>