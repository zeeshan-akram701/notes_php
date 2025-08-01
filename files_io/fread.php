<?php

$filename="text.txt";

$handle=fopen($filename,"r");

$data=fread($handle,filesize($filename));

echo "file content: <br>" .$data;
?>