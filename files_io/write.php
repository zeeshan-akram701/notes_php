<?php

$filename="text.txt";

$file=fopen($filename,"w");

if($file==false){
    echo "error";
exit();
}

fwrite($file,"this is the text i added now hello world : ");
fclose($file);


$file_open=fopen($filename,"r");
$filesize=filesize($filename);
$filetext=fread($file_open,$filesize);

fclose($file_open);
echo "$filetext";


?>