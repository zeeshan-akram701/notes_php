<?php
trait number{
    public function fun1(){
        echo "the fun1 <br>";
    }

    public function fun2(){
        echo "the fun2 <br>";
    }
}

trait animal{
    public function dog(){
        echo "dog function <br>";
    }

    public function cat(){
        echo "cat function <br>";
    }
}

trait food{
    public function milk(){
        echo "milk function<br> ";
    }
}

class memeber{
    use food;
    use animal;
    use number;
    use average;
}
trait average{
    function avg($x,$y){
        return (($x+$y)/2);
    }
}

$obj=new memeber;

$obj->dog();
$obj->milk();
$obj->cat();
$obj->fun1();
$obj->fun2();

$average=$obj->avg(10,15);
echo "<br>".$average;
?>