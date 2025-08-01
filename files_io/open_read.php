<?php
$filename="text.txt";

    $file= fopen($filename,"r");
    if($file==false){
        echo "error opening the file";
    exit();
    }
    $filesize=filesize($filename);
    $filetext= fread($file,$filesize);

        fclose($file);

        echo "the data of the file:  <br> ";

        echo "$filetext";

?>