<?php
// $arr =array("zeeshan",89,20.5,"A");

// var_dump($arr);
// //traversing of the array
// for($i=0;$i<count($arr);$i++){
//     echo "<br>$arr[$i] <br> ";
// }


$arr=array(1,2,3,4);
$size=count($arr);

for($i=0;$i<$size;$i++){
    $arr2[$size-$i-1]=$arr[$i];
}

for($i=0;$i<$size;$i++)
{
    echo "arr1[$i]=$$arr[$i]           arr2[$i]=$$arr2[$i] <br>";
} 


echo "<br>";
print_r($arr2);
print_r($arr);







// foreach($arr as $a)
// {
//     for($i=0;$i<=$size;$i++)
//     {
//         $arr2[$i]=$a;
//         $i++;
//     }
//     foreach($arr2 as $a2){
//         echo "$a2 <br>";
//     }
// }
// var_dump($arr2);
?>