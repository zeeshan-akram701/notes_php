<?php
// $day=4;

// switch($day){
//     case 1:
//         echo "monday";
//         break;
//     case 2:
//         echo "tuesday";
//         break;
//     case 3:
//         echo "wednesday";
//         break;
//     case 4:
//         echo "thursday";
//         break;
//     case 5:
//         echo "friday";
//         break;
//     case 6:
//         echo "saturday";
//         break;
//     case 7:
//         echo "sunday";
//         break;
//     default:
//         echo "invalid";
//         break;
// }

///create a calculator 

$num1=30;
$num2=10;

$operator="-";

switch($operator){
    case '+':
        echo $num1+$num2;
    case '-':
        echo $num1-$num2;
    case '*':
        echo $num1*$num2;
    case '/':
        echo $num1/$num2;
    case '%':
        echo $num1%$num2;
    default:
        echo "invalid";     
        
}

?>