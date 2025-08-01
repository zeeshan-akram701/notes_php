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
        $dbname="employee";
        $con= new mysqli($servername,$username,$password,$dbname);

        if($con->connect_error){
            die("connection fialed ". $con->connect_error());
        }
        
        $sql="insert into record(id,name,email)
        VALUES (13,'ali','zeeshan@gmail.com'),
         (123,'ali','zeeshan@gmail.com')";

        if($con->query($sql)===TRUE){
            
            echo"values added succesfully ";
        }
        else{
            echo "error creating a table".$con->error;
        }

        $con->close(); 
    ?>
</body>
</html>