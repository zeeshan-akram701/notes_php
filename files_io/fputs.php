<?php

$filename="text.txt";

$handle=fopen($filename,"a");
$bytes=fputs($handle,"hello php3 ");

echo "bytes = ".$bytes;

fclose($handle);

?>