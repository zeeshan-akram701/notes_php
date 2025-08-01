<?php

class first{
    var $price;
    var $title;

    function __construct($p,$t){
        $this->price=$p;
        $this->title=$t;
    }

    function getData(){
        echo "Title is :"."<mark>". $this->title. "</mark>". "   and ". "price is: " . $this->price . "<br>" ;
    }

    function  __destruct(){
     var_dump($this);
        echo "the end ";
    }
}
//end of class;

//main:

$obj1=new first(400,"programming");
$obj2=new first(90,"prog2");




$obj1->getData();
$obj2->getData();
?>