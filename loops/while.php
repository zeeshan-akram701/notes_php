<?php

$attempts=0;

// while($i<10){
//     echo "hello world"."<br> " ;
//     $i++;
// }
$correct_password="admin";

$password="admi";
while($attempts<3){
    // $password=readline("enter the password:  ");
    if($password===$correct_password){
        echo "login successfull";
        break;
    }
    else{
        echo "invalid ...try again <br>";
        $attempts++;
    }
}

    if($attempts==3){
        echo "to many attempts please try again later ";
    }
?>