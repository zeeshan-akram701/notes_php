<?php

// multilevel inheritance................
class animal{
    protected  $name;
    public  $age;

    public function details($n,$a){
        $this->name=$n;
        $this->age=$a;
    }

    public function getDetails(){
        echo "name: ". $this->name . "  age :".$this->age."<br>";
    }
}

class dog extends animal{
    function bark(){
        echo "the dog bark <br>";
    }
}

class puppy extends dog{
    function poon(){
        echo "the puppy poon";
    }
}

//main:

$myPuppy=new puppy;

$myPuppy->details("dog",1);
$myPuppy->getDetails();
$myPuppy->bark();
$myPuppy->poon();
?>

