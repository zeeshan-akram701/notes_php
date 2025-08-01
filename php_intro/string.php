<?php
echo strlen("hello");
echo "<br>";
echo str_word_count("hello hj");


//strtolower
//strtoupper
//str_replace("world","dolly",$x);//print hello dolly  and $x has the value hollo world
//strrev($x);

/*

<?php
echo "<input value='" . $x . "'>";
echo "<br>";
echo "<input value='" . trim($x) . "'>";
?> 

trim()=> used for remove white spaces from end or from start



Split the string into an array. Use the space character as separator:

$x = "Hello World!";
$y = explode(" ", $x);

//Use the print_r() function to display the result:
print_r($y);

/*
Result:
Array ( [0] => Hello [1] => World! )
*/

//explode() used for the making the array from string...




//concatenation of the strings using the . dot

$str1="<br>  n   hello";
$str2="world";
$str=$str1.$str2;
//output will be helloworld
echo  $str;


//substr   =>used for the slice like substr("hello world",6,5)=>gives the output 


//to check that the number is a string or other datatype we use the var_dump()


$abc = "hello world";
var_dump($abc);


//is_int()  bool(true or false)
//is_float()
//is_double()
//is_finite()
// is_infinite()
// is_numeric() 



//casting => gives the datatypes permanently 
// 
//string => $a=12 now=> $a= (string) $a;  //same for the other datatypes

?>