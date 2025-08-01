<?php

class animal{
    var  $name;
     var $age;

   function details(string $n, int $a){
        $this->name=$n;
        $this->age=$a;
    }

   function getDetails(){
        echo "name: ". $this->name . "  age :".$this->age;
    }
}

class dog extends animal{
  var $weight;

    function detail(string $n,int $a,int $w){
        animal::details($n,$a);
        $this->weight=$w;
    }
   function getDetail(){
    animal::getDetails();
    echo " weight:". $this->weight;

   }
}

$obj=new dog;

$obj->detail("tommy",2,12);
$obj->getDetail();

?>