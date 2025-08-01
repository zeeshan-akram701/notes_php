<?php

$obj=new class(30,30){
    var $x;
    var $y;
    function __construct($x,$y){
        $this->x=$x;
        $this->y=$y;
    }
    function add(){
        echo $this->x+$this->y;
    }
};
$obj->add();

// echo "sum: ".$sum;
?>