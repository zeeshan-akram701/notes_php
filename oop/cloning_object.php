<?php
class foo{
     var $var1="hello";


}

$x=new foo();

echo $x->var1;
$y=$x;//refrecne then the value change when the value of change ..
//and when we use clone keyword like : $y=clone $x  then y not chnage 
echo "<br>".$y->var1;

$x->var1="change";
echo "<br>".$y->var1;

//output hello 
//hello 
//change


//after changing the code and using the keyword clone then the output:
//hello
//hello
// hello
?>