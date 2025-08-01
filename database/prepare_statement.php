<?php
$username= "root";
$password="1Zeeshan!";
$servername="localhost";
$database="employee";
$con=new mysqli($servername,$username,$password,$database);

if($con->connect_error){
    die("connection error".$con->connect_error);
}

else{
    $sql="CREATE table eData(
    firstname varchar(16) not null,
    lastname varchar(16) not null,
    email varchar(40) not null
    )";

    if($con->query($sql)===TRUE){
        echo "table created successfully<br>";
    }
    else{
        echo "error the table was not created".$con->error;
    }
    
}

$stmt=$con->prepare("INSERT  INTO eData(firstname,lastname,email)
VALUES (?,?,?) ");

if(!$stmt){
    die("prepare failed".$con->error);
}
$stmt->bind_param("sss",$firstname,$lastname,$email);

$firstname="zeeshan";
$lastname="akram";
$email="zeeshan@gmail.com";
$stmt->execute();


$firstname="ali";
$lastname="ahmed";
$email="ali@gmail.com";
$stmt->execute();


$firstname="eshan";
$lastname="kram";
$email="eshan@gmail.com";
$stmt->execute();

echo "the values are added to the database";

$stmt->close();
$con->close();
?>