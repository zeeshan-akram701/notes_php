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

        $con=mysqli_connect($servername,$username,$password);

        if(!$con){
            die("connection fialed ". mysqli_connect_error());
        }
        else{
            echo "connected successfully ";
        }
    ?>
</body>
</html>