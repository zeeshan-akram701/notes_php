<?php
$filename="text.txt";

$handle=fopen($filename,"r");

if($handle){
    echo "filed opened successfully";
    
    
}
else{
    echo "error opening the file";
}

fclose($handle);
?>