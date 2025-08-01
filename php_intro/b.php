<?php
include 'a.php';

//1) $add=$GLOBALS['x']+$GLOBALS['y'];

//2)
// $add=fn($a,$b)=>$a+$b;


// echo "the sum is :". $add($x,$y);

$add=fn()=>$x+$y;
$sum=$x+$y;
 
echo "the sum is :". $add()."<br>" ."the another sum is : " . $sum;

?>