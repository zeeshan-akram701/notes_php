<?php
$filename="text.txt";
// $handle=fopen($filename,"r");

$content=file_get_contents($filename);

echo "file content : <br> ". $content;
// fclose($handle);
?>