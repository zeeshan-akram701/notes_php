<?php
$arr=array(1,2,3,4);

$size=count($arr);
$i=0;

while($i<$size){
    echo "the value at index $i is $arr[$i] <br>";
    $i++;
}


// count the vowels from the string 
$line="this is the line .";
$size=strlen($line);

$vowel="aeiou";
$i=0;
$count=0;

while($i<$size){
    if(str_contains($vowel,$line[$i])){
        $count++;
    }
    $i++;
}
echo "the number of vowels are: $count";

?>