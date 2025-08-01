<?php
// $arr=array(10,20,30,40);
// foreach($arr as $a){
//     $index=array_search($a,$arr);
//     echo $a." this value is on the index $index" . "<br>";
// }

// foreach($arr as $a=>$v){
//     echo "key: $a and value: $v <br>";
// }



//associative arrays:

// $stadiums=array("gaddafi"=>"lahore","karachoi"=>"karachi");
// foreach($stadiums as $n=>$c){
//     echo "stadium_name: $n". "city: $c\n";
// }




// multidimensional array

$arr=array(
    array(1,2,3,4),
    array("one","two","three","four"),
    array("one"=>1,"two"=>2,"three"=>3)
);
foreach($arr as $idx=>$val)
{
    echo "array no $idx: " . "<br>";
    
    foreach($val as $k=>$v)
    {
        echo "$k=>$v " . "<br>";
    }
    echo "<br>";
}
?>