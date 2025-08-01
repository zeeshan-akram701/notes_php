<?php
$username="admin";
$password=1234;

if($username=="admin" && $password==1234){
    echo "welcome admin";
}
else if($username=="user" && $password==1212) {
    echo "welcome user";
}
else{
    echo "invalid user";
}

?>