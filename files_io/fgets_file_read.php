<?php
$filename="text.txt";
$handle=fopen($filename,"r");

while(($line =fgets($handle))!==false){
    echo $line . "<br>";
}

fclose($handle);
?>