<?php

class first{
    var $price;
    var $title;

    function setData($p,$t){
        $this->price=$p;
        $this->title=$t;
    }

    function getData(){
        echo "Title is :"."<mark>". $this->title. "</mark>". "   and ". "price is: " . $this->price . "<br>" ;
    }
}
//end of class;

//main:

$obj1=new first;
$obj2=new first;


$obj1->setData(400,"programming");
$obj2->setData(90,"prog2");

$obj1->getData();
$obj2->getData();
?>